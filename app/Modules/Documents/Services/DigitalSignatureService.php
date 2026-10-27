<?php

namespace App\Modules\Documents\Services;

use App\Enums\DigitalSignatureMode;
use App\Models\ApprovalRequest;
use App\Models\DigitalSignature;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReorderRequest;
use App\Models\User;
use App\Modules\Common\Attachments\AttachmentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

class DigitalSignatureService
{
    public function __construct(
        private readonly AttachmentService $attachmentService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function store(array $data, User $actor, Request $request): DigitalSignature
    {
        $source = $this->printableDocumentService->resolveAccessibleSource(
            $actor,
            (string) $data['source_type'],
            (int) $data['source_id']
        );

        $mode = $data['signature_mode'] instanceof DigitalSignatureMode
            ? $data['signature_mode']
            : DigitalSignatureMode::from($data['signature_mode']);

        if ($mode === DigitalSignatureMode::TypedAcknowledgement && blank($data['typed_acknowledgement'] ?? null)) {
            throw ValidationException::withMessages([
                'typed_acknowledgement' => __('Typed acknowledgement text is required for this signature mode.'),
            ]);
        }

        if ($mode === DigitalSignatureMode::UploadedSignature && ! ($data['signature_file'] ?? null) instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'signature_file' => __('An uploaded signature file is required for this signature mode.'),
            ]);
        }

        if ($mode === DigitalSignatureMode::DrawnSignature && blank($data['drawn_signature_data'] ?? null)) {
            throw ValidationException::withMessages([
                'drawn_signature_data' => __('A drawn signature is required for this signature mode.'),
            ]);
        }

        $attachment = null;

        if ($mode === DigitalSignatureMode::UploadedSignature) {
            $attachment = $this->attachmentService->storeFor($source, $data['signature_file'], (int) $actor->id, [
                'purpose' => 'digital_signature',
                'visibility' => 'site_users',
                'site_id' => $this->siteIdFor($source),
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
                'max_size_kb' => 4096,
            ]);
        }

        if ($mode === DigitalSignatureMode::DrawnSignature) {
            $attachment = $this->storeDrawnSignature($source, (string) $data['drawn_signature_data'], $actor);
        }

        $hashSource = match ($mode) {
            DigitalSignatureMode::TypedAcknowledgement => (string) ($data['typed_acknowledgement'] ?? ''),
            DigitalSignatureMode::PhysicalPlaceholder => 'physical_placeholder:'.($data['signer_name'] ?? ''),
            default => $attachment?->checksum_sha256 ?? '',
        };

        return DigitalSignature::query()->create([
            'signable_type' => $source::class,
            'signable_id' => $source->getKey(),
            'signature_role' => $data['signature_role'],
            'signature_mode' => $mode->value,
            'signed_by' => $actor->id,
            'signer_name' => $data['signer_name'],
            'typed_acknowledgement' => $data['typed_acknowledgement'] ?? null,
            'signature_attachment_id' => $attachment?->id,
            'signature_hash' => hash('sha256', $hashSource),
            'metadata' => [
                'source_alias' => $data['source_type'],
            ],
            'signed_at' => now(),
            'ip_address' => $request->ip(),
            'remarks' => $data['remarks'] ?? null,
        ])->fresh(['signer', 'signatureAttachment']);
    }

    private function storeDrawnSignature(Model $source, string $dataUrl, User $actor)
    {
        if (! preg_match('/^data:image\/png;base64,/', $dataUrl)) {
            throw ValidationException::withMessages([
                'drawn_signature_data' => __('Drawn signatures must be submitted as PNG image data.'),
            ]);
        }

        $binary = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1), true);

        if ($binary === false) {
            throw ValidationException::withMessages([
                'drawn_signature_data' => __('The drawn signature payload could not be decoded.'),
            ]);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'sig_');
        File::put($tempPath, $binary);
        $uploadedFile = new SymfonyUploadedFile($tempPath, 'drawn-signature.png', 'image/png', null, true);

        try {
            return $this->attachmentService->storeFor($source, $uploadedFile, (int) $actor->id, [
                'purpose' => 'digital_signature',
                'visibility' => 'site_users',
                'site_id' => $this->siteIdFor($source),
                'allowed_extensions' => ['png'],
                'max_size_kb' => 4096,
            ]);
        } finally {
            @unlink($tempPath);
        }
    }

    private function siteIdFor(Model $source): ?int
    {
        return match (true) {
            isset($source->site_id) && filled($source->site_id) => (int) $source->site_id,
            $source instanceof EquipmentMovement => $source->destination_site_id ? (int) $source->destination_site_id : ($source->source_site_id ? (int) $source->source_site_id : null),
            $source instanceof PurchaseReorderRequest => (int) $source->site_id,
            $source instanceof PurchaseReceipt => (int) $source->site_id,
            $source instanceof MaterialIssueRequest => (int) $source->site_id,
            $source instanceof EquipmentMaintenanceRecord => (int) $source->site_id,
            $source instanceof ApprovalRequest => (int) $source->site_id,
            default => null,
        };
    }
}
