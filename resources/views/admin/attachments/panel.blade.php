@php
    use App\Models\MediaCategory;
    use App\Models\MediaFolder;

    $allowedExtensions = 'JPG, PNG, PDF, DOC, DOCX, XLS, XLSX';

    $categoryOptions = MediaCategory::query()->whereNull('deleted_at')->orderBy('name')->pluck('name', 'id')->all();

    // Load flat folder list with parent label for the dropdown
    // $allFolders = MediaFolder::query()
    //     ->with('parent')
    //     ->whereNull('deleted_at')
    //     ->orderBy('name')
    //     ->get()
    //     ->map(fn ($f) => [
    //         'id'    => $f->id,
    //         'label' => $f->parent ? $f->parent->name . ' / ' . $f->name : $f->name,
    //         'slug'  => $f->slug,
    //     ]);

    $allFolders = collect();

    $parents = MediaFolder::with('children')->whereNull('parent_id')->orderBy('name')->get();

    foreach ($parents as $parent) {
        $allFolders->push([
            'id' => $parent->id,
            'label' => $parent->name,
        ]);

        foreach ($parent->children as $child) {
            $allFolders->push([
                'id' => $child->id,
                'label' => '— ' . $child->name,
            ]);
        }
    }

    // Auto-detect module-wise default folder slug
    $defaultFolderSlug = $defaultFolderSlug ?? null;
    $multiple = $multiple ?? false;
    $folderRequired = $folderRequired ?? false;
    if (!$defaultFolderSlug && isset($attachable)) {
        $defaultFolderSlug = match (true) {
            $attachable instanceof \App\Models\Project => 'project',
            $attachable instanceof \App\Models\Site => 'site',
            $attachable instanceof \App\Models\Employee => 'employee',
            $attachable instanceof \App\Models\Equipment => 'equipment',
            $attachable instanceof \App\Models\EquipmentMovement => 'equipment-movement',
            $attachable instanceof \App\Models\EquipmentMaintenanceRecord => 'equipment-maintenance',
            $attachable instanceof \App\Models\MaterialTransfer => 'material',
            $attachable instanceof \App\Models\ProgressReport => 'progress-report',
            $attachable instanceof \App\Models\PurchaseReceipt => 'purchase',
            default => 'general',
        };
    }

    $defaultFolderId = $defaultFolderSlug ? $allFolders->firstWhere('slug', $defaultFolderSlug)['id'] ?? null : null;
@endphp

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-6">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Attachments') }}</h3>
            <p class="text-sm text-[#8D9BAD] mt-1">
                {{ __('Keep private drawings, approvals, forms, and working documents in one secure place.') }}</p>
        </div>
        <div
            class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold tracking-wider uppercase">
            {{ __('Private Storage') }}
        </div>
    </div>

    @isset($uploadRoute)
        @can($uploadPermission)
            <form action="{{ $uploadRoute }}" method="POST" enctype="multipart/form-data"
                class="rounded-2xl border border-dashed border-blue-300 bg-blue-50/20 p-5">
                @csrf

                {{-- site_id: hidden when the parent context provides it; selector when it does not --}}
                @if (!empty($siteId))
                    <input type="hidden" name="site_id" value="{{ $siteId }}">
                @elseif (!empty($sites))
                    <x-form.select2 name="site_id" :label="__('Site')" :options="collect($sites)->pluck('name', 'id')->all()" :selected="old('site_id')" :placeholder="__('Select site')"
                        col="col-span-12" required />
                @endif

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12">
                        <label for="attachment_file"
                            class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">
                            {{ $multiple ? __('Attachment Files') : __('Attachment File') }}
                            <span class="text-[#EF4444]">*</span>
                        </label>
                        <input id="attachment_file" type="file" name="{{ $multiple ? 'files[]' : 'file' }}" required {{ $multiple ? 'multiple' : '' }}
                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                            class="@error('file') border-red-500 @else border-[#E2E6EA] @enderror @error('files') border-red-500 @enderror @error('files.*') border-red-500 @enderror w-full rounded-[12px] border bg-white px-4 py-2.5 text-sm text-[#0D1828] file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:hover:bg-blue-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white focus:border-blue-500 focus:outline-none transition">
                        <x-input-error :messages="$errors->get('file')" class="mt-1" />
                        <x-input-error :messages="$errors->get('files')" class="mt-1" />
                        <x-input-error :messages="$errors->get('files.*')" class="mt-1" />
                        <p class="text-xs text-[#8D9BAD] mt-2">
                            {{ __('Accepted: :types • Max 10 MB • Stored privately', ['types' => $allowedExtensions]) }}</p>
                    </div>

                    <x-form.select2 name="folder_id" :label="__('Folder')" :options="$allFolders->pluck('label', 'id')->all()" :selected="old('folder_id', $defaultFolderId)" :placeholder="__('Select folder')"
                        :req="$folderRequired ? 'true' : null"
                        col="col-span-12 md:col-span-6" />

                    <x-form.select2 name="category_id" :label="__('Category')" :options="$categoryOptions" :selected="old('category_id')" :placeholder="__('Select category')"
                        col="col-span-12 md:col-span-6" required />

                    <x-form.input name="purpose" :label="__('Purpose')" :value="old('purpose')" :placeholder="__('e.g. Site handover, drawing revision, invoice scan')"
                        col="col-span-12 md:col-span-6" required />

                    <x-form.textarea name="notes" :label="__('Internal Notes')" :value="old('notes')" :placeholder="__('Optional context for this file')"
                        col="col-span-12 md:col-span-6" :rows="3" />
                </div>

                <div class="mt-4 flex items-center justify-between gap-4 flex-wrap">
                    <p class="text-xs text-[#8D9BAD]">{{ __('Downloads are access-controlled and every download is logged.') }}
                    </p>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700">
                        {{ __('Upload Attachment') }}
                    </button>
                </div>
            </form>
        @endcan
    @endisset

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($attachable->attachments as $attachment)
            @php
                $ext           = strtolower($attachment->file_extension);
                $isPreviewable = in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true);
                $categoryLabel = $attachment->mediaCategory?->name ?? '—';
                $folderLabel   = $attachment->mediaFolder?->name;
                $downloadRoute = route('admin.attachments.download', $attachment);
                $sourceType    = class_basename($attachment->attachable_type ?? '');
                $sourceLabel   = str($sourceType)->snake()->replace('_', ' ')->title()->toString();

                $extColors = match (true) {
                    in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']) => ['bg' => 'bg-[#EFF6FF]', 'text' => 'text-[#1D4ED8]'],
                    $ext === 'pdf'                                        => ['bg' => 'bg-[#FEF2F2]', 'text' => 'text-[#B91C1C]'],
                    in_array($ext, ['doc', 'docx'])                       => ['bg' => 'bg-[#EFF6FF]', 'text' => 'text-[#1E40AF]'],
                    in_array($ext, ['xls', 'xlsx'])                       => ['bg' => 'bg-[#F0FDF4]', 'text' => 'text-[#15803D]'],
                    default                                                => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700'],
                };
            @endphp

            <div class="rounded-[16px] border border-[#E2E6EA] bg-white p-4 flex flex-col gap-3 hover:border-blue-500 transition">
                {{-- Header: icon + name --}}
                <div class="flex items-start gap-3">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $extColors['bg'] }} {{ $extColors['text'] }} font-bold text-xs uppercase">
                        {{ strtoupper(substr($ext, 0, 4)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="font-semibold text-[#0F1B2D] text-sm break-all leading-snug">{{ $attachment->original_name }}</p>
                        <p class="text-xs text-[#8D9BAD] mt-0.5">{{ number_format($attachment->file_size / 1024, 0) }} KB</p>
                    </div>
                </div>

                {{-- Category & folder badges --}}
                <div class="flex flex-wrap gap-1.5">
                    @if ($categoryLabel !== '—')
                        <span class="inline-flex items-center rounded-full bg-[#F0FDF4] px-2 py-0.5 text-xs font-medium text-[#16A34A] border border-[#BBF7D0]">
                            {{ $categoryLabel }}
                        </span>
                    @endif
                    @if ($folderLabel)
                        <span class="inline-flex items-center rounded-full bg-[#EFF6FF] px-2 py-0.5 text-xs font-medium text-[#1D4ED8] border border-[#BFDBFE]">
                            <i class="fa-solid fa-folder text-[9px] mr-1"></i>{{ $folderLabel }}
                        </span>
                    @endif
                </div>

                {{-- Purpose --}}
                @if ($attachment->purpose)
                    <p class="text-xs text-[#475467] -mt-1">{{ $attachment->purpose }}</p>
                @endif

                {{-- Meta info --}}
                <div class="text-xs text-[#8D9BAD] space-y-0.5">
                    @if ($attachment->site)
                        <p><span class="font-medium text-[#475467]">{{ __('Site') }}:</span> {{ $attachment->site->site_name }}</p>
                    @endif
                    @if ($sourceLabel)
                        <p><span class="font-medium text-[#475467]">{{ __('Module') }}:</span> {{ $sourceLabel }}</p>
                    @endif
                    <p>{{ $attachment->uploaded_at?->format('d M Y') }} · {{ $attachment->uploader?->name ?? __('System') }}</p>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 mt-auto pt-2 border-t border-[#F1F5F9] flex-wrap">
                    @if ($isPreviewable)
                        <a href="{{ $downloadRoute }}?inline=1" target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-medium text-[#475467] hover:bg-[#F8FAFC]">
                            <i class="fa-regular fa-eye"></i> {{ __('Preview') }}
                        </a>
                    @endif
                    <a href="{{ $downloadRoute }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-medium text-[#475467] hover:bg-[#F8FAFC]">
                        <i class="fa-solid fa-download"></i> {{ __('Download') }}
                    </a>
                    @isset($destroyRouteFactory)
                        @can($destroyPermission ?? $uploadPermission)
                            <form action="{{ $destroyRouteFactory($attachment) }}" method="POST" class="ml-auto"
                                data-attachment-delete-form data-attachment-name="{{ $attachment->original_name }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-[#FECACA] px-3 py-1.5 text-xs font-medium text-[#B91C1C] hover:bg-[#FEF2F2]">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        @endcan
                    @endisset
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center">
                <p class="text-[#0F1B2D] font-semibold">{{ __('No attachments uploaded yet.') }}</p>
                <p class="text-sm text-[#8D9BAD] mt-2">
                    {{ __('Once files are added, they will appear here with preview, download, and audit-friendly upload details.') }}
                </p>
            </div>
        @endforelse
    </div>
</div>

@once
    @push('scripts')
        <script>
            (function() {
                function initAttachmentDeleteConfirmation() {
                    document.querySelectorAll('[data-attachment-delete-form]').forEach(function(form) {
                        if (form.dataset.attachmentDeleteReady === '1') {
                            return;
                        }

                        form.dataset.attachmentDeleteReady = '1';

                        form.addEventListener('submit', function(event) {
                            if (form.dataset.attachmentDeleteConfirmed === '1') {
                                return;
                            }

                            event.preventDefault();

                            const attachmentName = form.dataset.attachmentName ||
                                '{{ __('this attachment') }}';

                            if (typeof window.showConfirmDialog !== 'function') {
                                if (window.confirm(`{{ __('Delete') }} "${attachmentName}"?`)) {
                                    form.dataset.attachmentDeleteConfirmed = '1';
                                    form.requestSubmit();
                                }

                                return;
                            }

                            window.showConfirmDialog({
                                title: @json(__('Delete attachment?')),
                                message: `${@json(__('You are about to remove'))} <strong>${attachmentName}</strong>. ${@json(__('This file will be deleted from private storage and cannot be restored.'))}`,
                                icon: 'warning',
                                confirmButtonText: @json(__('Yes, delete it')),
                                cancelButtonText: @json(__('Keep attachment')),
                            }).then(function(result) {
                                if (!result.isConfirmed) {
                                    return;
                                }

                                form.dataset.attachmentDeleteConfirmed = '1';
                                form.requestSubmit();
                            });
                        });
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initAttachmentDeleteConfirmation);
                } else {
                    initAttachmentDeleteConfirmation();
                }
            })
            ();
        </script>
    @endpush
@endonce
