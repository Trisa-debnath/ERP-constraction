@php
    use App\Enums\ArchiveStatus;
    use App\Enums\DigitalSignatureMode;
@endphp

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-6">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Print, Sign & Archive') }}</h3>
            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Generate official PDFs, record acknowledgements, and keep immutable archive copies with checksums and audit logs.') }}</p>
        </div>
        <div class="px-3 py-2 rounded-full bg-[#FFF7E8] text-[#B45309] text-xs font-semibold tracking-[0.08em] uppercase">
            {{ __('Phase 18 Filing') }}
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 xl:col-span-5 space-y-4">
            <div class="rounded-2xl border border-[#E2E6EA] p-5">
                <h4 class="text-base font-semibold text-[#0F1B2D]">{{ __('Generate Documents') }}</h4>
                <div class="mt-4 space-y-3">
                    @foreach ($templates as $template)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-3 flex items-center justify-between gap-3 flex-wrap">
                            <div>
                                <p class="font-semibold text-[#0F1B2D]">{{ $template['label'] }}</p>
                                <p class="text-sm text-[#8D9BAD]">{{ __('Current print route generates a stored PDF and logs the action.') }}</p>
                            </div>
                            <a href="{{ $template['route'] }}" target="_blank" class="inline-flex items-center rounded-full bg-[#F59E0B] px-4 py-2 text-sm font-semibold text-white">
                                {{ __('Open PDF') }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- @can('admin.digital-signatures.store')
                <form action="{{ route('admin.digital-signatures.store') }}" method="POST" enctype="multipart/form-data" x-data="{ mode: '{{ old('signature_mode', DigitalSignatureMode::TypedAcknowledgement->value) }}' }" class="rounded-2xl border border-dashed border-[#FF6A00] bg-[#FFFDF7] p-5">
                    @csrf
                    <input type="hidden" name="source_type" value="{{ $sourceType }}">
                    <input type="hidden" name="source_id" value="{{ $source->id }}">
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.input name="signature_role" :label="__('Signature Role')" :value="old('signature_role')" col="col-span-12 md:col-span-6" req="true" />
                        <x-form.input name="signer_name" :label="__('Signer Name')" :value="old('signer_name', auth()->user()?->name)" col="col-span-12 md:col-span-6" req="true" />
                        <x-form.select2 name="signature_mode" :label="__('Signature Mode')" :options="DigitalSignatureMode::options()" :selected="old('signature_mode', DigitalSignatureMode::TypedAcknowledgement->value)" col="col-span-12 md:col-span-6" req="true" x-model="mode" />
                        <x-form.textarea name="remarks" :label="__('Remarks')" :value="old('remarks')" col="col-span-12 md:col-span-6" />
                        <div class="col-span-12" x-show="mode === '{{ DigitalSignatureMode::TypedAcknowledgement->value }}'">
                            <x-form.textarea name="typed_acknowledgement" :label="__('Typed Acknowledgement')" :value="old('typed_acknowledgement')" col="col-span-12" :rows="3" />
                        </div>
                        <div class="col-span-12" x-show="mode === '{{ DigitalSignatureMode::UploadedSignature->value }}'">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Signature File') }}</label>
                            <input type="file" name="signature_file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-[14px] border border-[#E2E6EA] bg-white px-4 py-3 text-[15px] text-[#0D1828]">
                            <x-input-error :messages="$errors->get('signature_file')" class="mt-1" />
                        </div>
                        <div class="col-span-12" x-show="mode === '{{ DigitalSignatureMode::DrawnSignature->value }}'">
                            <x-form.textarea name="drawn_signature_data" :label="__('Drawn Signature Data URL')" :value="old('drawn_signature_data')" col="col-span-12" :rows="3" />
                            <p class="text-xs text-[#8D9BAD] mt-2">{{ __('Use a PNG data URL from the drawing surface integration when available.') }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center rounded-full bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white">
                            {{ __('Record Signature') }}
                        </button>
                    </div>
                </form>
            @endcan --}}
        </div>

        <div class="col-span-12 xl:col-span-7 space-y-4">
            <div class="rounded-2xl border border-[#E2E6EA] p-5">
                <h4 class="text-base font-semibold text-[#0F1B2D]">{{ __('Filed Documents') }}</h4>
                <div class="mt-4 space-y-3">
                    @forelse ($source->printableDocuments as $document)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-4">
                            <div class="flex items-start justify-between gap-4 flex-wrap">
                                <div>
                                    <div class="font-semibold text-[#0F1B2D]">{{ $document->title }}</div>
                                    <div class="text-sm text-[#8D9BAD] mt-1">
                                        {{ $document->document_number }} · {{ strtoupper($document->template_version) }} · {{ $document->generated_at?->format('d M Y, h:i A') }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $document->archive_status === ArchiveStatus::Filed ? 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]' }}">
                                        {{ ucfirst($document->archive_status->value) }}
                                    </span>
                                    @can('admin.printable-documents.download')
                                    <a href="{{ route('admin.printable-documents.download', $document) }}" class="inline-flex items-center rounded-full border border-[#E2E6EA] px-3 py-2 text-sm font-medium text-[#475467]">
                                        {{ __('Download') }}
                                    </a>
                                    @endcan
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-12 gap-3 text-sm">
                                <div class="col-span-12 md:col-span-4">
                                    <p class="text-[#8D9BAD] uppercase text-xs">{{ __('Checksum') }}</p>
                                    <p class="text-[#0F1B2D] mt-1 break-all">{{ str($document->generated_file_hash)->limit(20) }}</p>
                                </div>
                                <div class="col-span-12 md:col-span-4">
                                    <p class="text-[#8D9BAD] uppercase text-xs">{{ __('Print Count') }}</p>
                                    <p class="text-[#0F1B2D] mt-1">{{ $document->print_count }}</p>
                                </div>
                                <div class="col-span-12 md:col-span-4">
                                    <p class="text-[#8D9BAD] uppercase text-xs">{{ __('Last Printed') }}</p>
                                    <p class="text-[#0F1B2D] mt-1">{{ $document->last_printed_at?->format('d M Y, h:i A') ?: '—' }}</p>
                                </div>
                            </div>
                            @if ($document->archiveRecords->isNotEmpty())
                                <div class="mt-3 text-sm text-[#475467]">
                                    {{ __('Archive metadata') }}:
                                    {{ collect($document->archiveRecords->first()->search_metadata['keywords'] ?? [])->filter()->join(', ') ?: '—' }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                            {{ __('No printable documents generated yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- <div class="rounded-2xl border border-[#E2E6EA] p-5">
                <h4 class="text-base font-semibold text-[#0F1B2D]">{{ __('Digital Signatures') }}</h4>
                <div class="mt-4 space-y-3">
                    @forelse ($source->digitalSignatures as $signature)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-4">
                            <div class="flex items-start justify-between gap-4 flex-wrap">
                                <div>
                                    <div class="font-semibold text-[#0F1B2D]">{{ $signature->signature_role }}</div>
                                    <div class="text-sm text-[#8D9BAD] mt-1">{{ $signature->signer_name }} · {{ str($signature->signature_mode->value)->replace('_', ' ')->title() }} · {{ $signature->signed_at?->format('d M Y, h:i A') }}</div>
                                </div>
                                @if ($signature->signatureAttachment)
                                    <a href="{{ route('admin.attachments.download', $signature->signatureAttachment) }}" class="inline-flex items-center rounded-full border border-[#E2E6EA] px-3 py-2 text-sm font-medium text-[#475467]">
                                        {{ __('Download Signature') }}
                                    </a>
                                @endif
                            </div>
                            @if ($signature->typed_acknowledgement)
                                <p class="mt-3 text-sm text-[#475467] whitespace-pre-line">{{ $signature->typed_acknowledgement }}</p>
                            @endif
                            @if ($signature->remarks)
                                <p class="mt-2 text-sm text-[#8D9BAD]">{{ $signature->remarks }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                            {{ __('No digital signatures recorded yet.') }}
                        </div>
                    @endforelse
                </div>
            </div> --}}
        </div>
    </div>
</div>
