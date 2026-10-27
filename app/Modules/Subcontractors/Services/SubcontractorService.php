<?php

namespace App\Modules\Subcontractors\Services;

use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\User;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Repositories\SubcontractorContractRepository;
use App\Repositories\SubcontractorRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubcontractorService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    public function createSubcontractor(array $data, User $actor): Subcontractor
    {
        $data['created_by'] = $actor->id;
        $data['updated_by'] = $actor->id;

        return SubcontractorRepository::create($data);
    }

    public function updateSubcontractor(Subcontractor $subcontractor, array $data, User $actor): Subcontractor
    {
        $data['updated_by'] = $actor->id;
        $subcontractor->update($data);

        return $subcontractor->fresh();
    }

    public function createContract(array $data, User $actor): SubcontractorContract
    {
        return DB::transaction(function () use ($data, $actor) {
            $data['contract_number'] = $this->documentNumberService->next(
                'subcontractor_contract',
                scope: (string) $data['site_id'],
                prefix: 'SCT',
            );
            $data['retention_release_date'] = $this->resolveRetentionReleaseDate($data['end_date'] ?? null);
            $data['created_by'] = $actor->id;
            $data['updated_by'] = $actor->id;

            return SubcontractorContractRepository::create($data);
        });
    }

    public function updateContract(SubcontractorContract $contract, array $data, User $actor): SubcontractorContract
    {
        $data['retention_release_date'] = $this->resolveRetentionReleaseDate($data['end_date'] ?? null);
        $data['updated_by'] = $actor->id;
        $contract->update($data);

        return $contract->fresh();
    }

    private function resolveRetentionReleaseDate(?string $endDate): ?string
    {
        if (blank($endDate)) {
            return null;
        }

        $days = (int) config('construction.subcontractor.retention_release_days', 90);

        return Carbon::parse($endDate)->addDays($days)->toDateString();
    }
}
