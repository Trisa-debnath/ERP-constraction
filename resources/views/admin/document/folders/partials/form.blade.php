@props([
    'folder' => null,
    'action',
    'method' => 'POST',
    'submitLabel',
    'sites' => collect(),
    'foldersBySite' => collect(),
    'selectedSiteId' => null,
    'selectedParentId' => null,
    'allowParentSelection' => true,
])

@php
    $siteOptions = $sites->pluck('site_name', 'id')->toArray();
    $currentSiteId = (string) old('site_id', $selectedSiteId ?? $folder?->site_id);
    $currentParentId = (string) old('parent_id', $selectedParentId ?? $folder?->parent_id);
    $formIdentifier = 'folder-'.\Illuminate\Support\Str::uuid();
@endphp

<div class="overflow-hidden rounded-[28px] border border-[#E2E6EA] bg-white shadow-[0_20px_60px_rgba(15,23,42,0.05)]">
    <div class="border-b border-[#EEF2F6] px-6 py-5">
        <h2 class="text-lg font-bold text-[#0F1B2D]">{{ $folder ? __('Edit Folder') : __('Create Folder') }}</h2>
        <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Use folders to keep site documents organized by discipline, package, or issue sequence.') }}</p>
    </div>

    <form action="{{ $action }}" method="POST" class="p-6 space-y-5">
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="grid grid-cols-12 gap-4">
            @if ($allowParentSelection)
                <x-form.select2 inputId="folder_site_id" name="site_id" :label="__('Site')" :options="$siteOptions" :selected="$currentSiteId" req="true" col="col-span-12 md:col-span-6" />
                <x-form.select2 inputId="folder_parent_id" name="parent_id" :label="__('Parent Folder')" :options="['' => __('Top Level')]" :selected="$currentParentId" col="col-span-12 md:col-span-6" />
            @else
                <div class="col-span-12 md:col-span-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Site') }}</p>
                    <p class="mt-2 rounded-2xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-sm font-medium text-[#0F172A]">{{ $folder?->site?->site_name ?? __('Unknown') }}</p>
                </div>
                <div class="col-span-12 md:col-span-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Parent Folder') }}</p>
                    <p class="mt-2 rounded-2xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-sm font-medium text-[#0F172A]">{{ $folder?->parent?->path ?? __('Top Level') }}</p>
                </div>
            @endif

            <x-form.input name="name" :label="__('Folder Name')" :value="old('name', $folder?->name)" req="true" :placeholder="__('e.g. Structural / Drawings')" col="col-span-12" />
        </div>

        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('admin.documents.folders.index') }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-3 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
                {{ __('Back') }}
            </a>
            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs">
                {{ $submitLabel }}
            </button>
        </div>
    </form>
</div>

@if ($allowParentSelection)
    @push('scripts')
        <script>
            (function() {
                const formKey = '{{ $formIdentifier }}';
                const siteSelect = document.getElementById('folder_site_id');
                const parentSelect = document.getElementById('folder_parent_id');

                if (!siteSelect || !parentSelect || parentSelect.dataset.folderSyncReady === formKey) {
                    return;
                }

                parentSelect.dataset.folderSyncReady = formKey;

                const foldersBySite = @json($foldersBySite);
                const initialParent = parentSelect.dataset.selected || @json($currentParentId);

                const rebuildOptions = (preferredValue = '') => {
                    const siteId = siteSelect.value || '';
                    const folders = foldersBySite[siteId] || [];

                    parentSelect.innerHTML = '';

                    const rootOption = document.createElement('option');
                    rootOption.value = '';
                    rootOption.textContent = @json(__('Top Level'));
                    parentSelect.appendChild(rootOption);

                    folders.forEach((folder) => {
                        const option = document.createElement('option');
                        option.value = folder.id;
                        option.textContent = folder.label;
                        parentSelect.appendChild(option);
                    });

                    const hasPreferred = folders.some((folder) => String(folder.id) === String(preferredValue));
                    parentSelect.value = hasPreferred ? String(preferredValue) : '';

                    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                        jQuery(parentSelect).trigger('change.select2');
                    }
                };

                siteSelect.addEventListener('change', function() {
                    rebuildOptions(parentSelect.value);
                });

                rebuildOptions(initialParent);
            })();
        </script>
    @endpush
@endif
