@extends('admin.layouts.master')

@section('title', __('Maintenance Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Maintenance'), 'url' => route('admin.equipment.maintenance.index')]]" current="{{ __('Maintenance Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $maintenanceRecord->maintenance_number }}</h1>
                    <p class="text-[#8D9BAD] mt-1">{{ $maintenanceRecord->equipment?->equipment_name ?? __('Equipment') }} · {{ $maintenanceRecord->maintenance_type }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="inline-flex rounded-full bg-[#F8FAFC] px-4 py-2 text-sm font-medium text-[#475467] border border-[#E2E8F0] capitalize">
                        {{ str($maintenanceRecord->status?->value ?? $maintenanceRecord->status)->replace('_', ' ') }}
                    </span>
                    <a href="{{ route('admin.equipment.maintenance.print', $maintenanceRecord) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                        {{ __('Print') }}
                    </a>
                    @if ($canStart)
                        <form action="{{ route('admin.equipment.maintenance.start', $maintenanceRecord) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="started_at" value="{{ now()->format('Y-m-d H:i:s') }}">
                            <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs shadow-xs">{{ __('Start Work') }}</button>
                        </form>
                    @endif
                    @if ($canCancel)
                        <form action="{{ route('admin.equipment.maintenance.cancel', $maintenanceRecord) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full border border-[#FCA5A5] text-[#B91C1C]">{{ __('Cancel') }}</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6 mt-6">
                <div class="col-span-12 md:col-span-3"><p class="text-sm text-[#8D9BAD] uppercase">{{ __('Site') }}</p><p class="mt-1 font-semibold text-[#0F1B2D]">{{ $maintenanceRecord->site?->site_name ?? __('Unassigned') }}</p></div>
                <div class="col-span-12 md:col-span-3"><p class="text-sm text-[#8D9BAD] uppercase">{{ __('Service Date') }}</p><p class="mt-1 font-semibold text-[#0F1B2D]">{{ $maintenanceRecord->service_date?->format('d M Y') ?? '—' }}</p></div>
                <div class="col-span-12 md:col-span-3"><p class="text-sm text-[#8D9BAD] uppercase">{{ __('Next Service Date') }}</p><p class="mt-1 font-semibold text-[#0F1B2D]">{{ $maintenanceRecord->next_service_date?->format('d M Y') ?? '—' }}</p></div>
                <div class="col-span-12 md:col-span-3"><p class="text-sm text-[#8D9BAD] uppercase">{{ __('Approved By') }}</p><p class="mt-1 font-semibold text-[#0F1B2D]">{{ $maintenanceRecord->approver?->name ?? '—' }}</p></div>
            </div>
        </div>

        @if ($canSubmit)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Submit for Approval') }}</h3>
                        <p class="text-sm text-[#8D9BAD] mt-1">{{ __('This record is currently saved as a draft. Submit it for approval when ready.') }}</p>
                    </div>
                    <form action="{{ route('admin.equipment.maintenance.submit', $maintenanceRecord) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white">{{ __('Submit') }}</button>
                    </form>
                </div>
            </div>
        @endif

        @if ($canComplete)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Complete Maintenance') }}</h3>
                <form action="{{ route('admin.equipment.maintenance.complete', $maintenanceRecord) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-4">
                    @csrf
                    @method('PATCH')
                    <x-form.input name="completed_at" type="datetime-local" label="{{ __('Completed At') }}" :value="now()->format('Y-m-d\\TH:i')" req="true" col="col-span-12 md:col-span-4" />
                    <x-form.input name="service_date" type="date" label="{{ __('Service Date') }}" :value="$maintenanceRecord->service_date?->toDateString() ?? now()->toDateString()" req="true" col="col-span-12 md:col-span-4" />
                    <x-form.select2 name="restore_equipment_status" label="{{ __('Restore Equipment Status') }}" :options="$equipmentStatuses" :selected="data_get($maintenanceRecord->metadata, 'pre_maintenance_status', \App\Enums\EquipmentStatus::AssignedToSite->value)" req="true" col="col-span-12 md:col-span-4" />
                    <x-form.input name="current_mileage" type="number" step="0.01" min="0" label="{{ __('Current Mileage') }}" :value="$maintenanceRecord->current_mileage ?? $maintenanceRecord->equipment?->current_mileage" col="col-span-12 md:col-span-4" />
                    <x-form.input name="current_hour_meter" type="number" step="0.01" min="0" label="{{ __('Current Hour Meter') }}" :value="$maintenanceRecord->current_hour_meter ?? $maintenanceRecord->equipment?->current_hour_meter" col="col-span-12 md:col-span-4" />
                    <x-form.input name="service_interval_days" type="number" min="1" label="{{ __('Interval Days') }}" :value="$maintenanceRecord->service_interval_days" col="col-span-12 md:col-span-4" />
                    <x-form.input name="service_interval_mileage" type="number" step="0.01" min="0" label="{{ __('Interval Mileage') }}" :value="$maintenanceRecord->service_interval_mileage" col="col-span-12 md:col-span-4" />
                    <x-form.input name="service_interval_hours" type="number" step="0.01" min="0" label="{{ __('Interval Hours') }}" :value="$maintenanceRecord->service_interval_hours" col="col-span-12 md:col-span-4" />
                    <x-form.input name="technician_vendor_name" label="{{ __('Technician / Vendor Name') }}" :value="$maintenanceRecord->technician_vendor_name" col="col-span-12 md:col-span-4" />
                    <x-form.input name="repair_status" label="{{ __('Repair Status') }}" :value="$maintenanceRecord->repair_status" col="col-span-12 md:col-span-4" />
                    <x-form.textarea name="remarks" label="{{ __('Completion Notes') }}" :value="$maintenanceRecord->remarks" col="col-span-12" />
                    <x-form.select2 name="completion_image_folder_id" label="{{ __('Attachment Folder') }}" :options="$attachmentFolders" :selected="old('completion_image_folder_id', $defaultAttachmentFolderId)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="completion_image_category_id" label="{{ __('Attachment Category') }}" :options="$attachmentCategories" :selected="old('completion_image_category_id')" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.textarea name="completion_image_notes" label="{{ __('Attachment Notes') }}" :value="old('completion_image_notes')" col="col-span-12" />
                    <div class="col-span-12">
                        <label for="completion_images" class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">
                            {{ __('Completion Images') }}
                        </label>
                        <input id="completion_images" type="file" name="completion_images[]" multiple accept=".jpg,.jpeg,.png"
                            class="@error('completion_images') border-red-500 @else border-[#E2E6EA] @enderror @error('completion_images.*') border-red-500 @enderror w-full rounded-[14px] border bg-white px-4 py-3 text-[15px] text-[#0D1828] file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:hover:bg-blue-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white focus:border-blue-500 focus:outline-none"
                            required>
                        <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Upload one or more maintenance completion images.') }}</p>
                        <x-input-error :messages="$errors->get('completion_images')" class="mt-1" />
                        <x-input-error :messages="$errors->get('completion_images.*')" class="mt-1" />
                    </div>
                    <div class="col-span-12 flex justify-end">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white">{{ __('Complete Maintenance') }}</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Scope & Cost') }}</h3>
                <p class="text-[#0F1B2D] mb-4">{{ $maintenanceRecord->maintenance_description }}</p>
                <div class="space-y-3">
                    @forelse ($maintenanceRecord->costItems as $item)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                            <p class="font-semibold text-[#0F1B2D]">{{ $item->item_name }}</p>
                            <p class="text-sm text-[#8D9BAD] mt-1">{{ $item->cost_category ?: __('General') }}</p>
                            <p class="text-sm text-[#475467] mt-2">{{ __('Qty') }}: {{ number_format((float) $item->quantity, 2) }} · {{ __('Total') }}: {{ number_format((float) $item->total_cost, 2) }}</p>
                        </div>
                    @empty
                        <p class="text-[#8D9BAD]">{{ __('No cost items captured yet.') }}</p>
                    @endforelse
                </div>
                <div class="mt-5 rounded-xl bg-[#FFFDF7] border border-[#FDE68A] px-4 py-3">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Total Cost') }}</p>
                    <p class="text-2xl font-bold text-[#92400E] mt-1">{{ number_format((float) $maintenanceRecord->maintenance_cost, 2) }}</p>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('History & Reminders') }}</h3>
                <div class="space-y-3 mb-6">
                    @forelse ($maintenanceRecord->histories as $history)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                            <p class="font-semibold text-[#0F1B2D]">{{ str($history->action_type)->replace('_', ' ')->title() }}</p>
                            <p class="text-sm text-[#8D9BAD] mt-1">{{ $history->happened_at?->format('d M Y, h:i A') }} · {{ $history->actor?->name ?? __('System') }}</p>
                            @if ($history->notes)
                                <p class="text-sm text-[#475467] mt-2">{{ $history->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-[#8D9BAD]">{{ __('No maintenance history recorded yet.') }}</p>
                    @endforelse
                </div>

                <div class="space-y-3">
                    @forelse ($maintenanceRecord->reminders as $reminder)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                            <p class="font-semibold text-[#0F1B2D]">{{ str($reminder->reminder_type?->value ?? $reminder->reminder_type)->replace('_', ' ')->title() }}</p>
                            <p class="text-sm text-[#8D9BAD] mt-1">
                                {{ __('Due Date') }}: {{ $reminder->due_date?->format('d M Y') ?? '—' }}
                                · {{ __('Mileage') }}: {{ $reminder->due_mileage !== null ? number_format((float) $reminder->due_mileage, 2) : '—' }}
                                · {{ __('Hour Meter') }}: {{ $reminder->due_hour_meter !== null ? number_format((float) $reminder->due_hour_meter, 2) : '—' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-[#8D9BAD]">{{ __('No reminders generated yet.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $maintenanceRecord,
            'multiple' => true,
            'siteId' => $maintenanceRecord->site_id,
            'uploadRoute' => route('admin.equipment.attachments.maintenance.store', $maintenanceRecord),
            'destroyRouteFactory' => fn ($attachment) => route('admin.equipment.attachments.maintenance.destroy', [$maintenanceRecord, $attachment]),
            'uploadPermission' => 'admin.equipment.attachments.maintenance.store',
            'destroyPermission' => 'admin.equipment.attachments.maintenance.destroy',
        ])

        @include('admin.printable-documents.panel', [
            'source' => $maintenanceRecord,
            'sourceType' => 'equipment_maintenance_record',
            'templates' => [
                [
                    'label' => __('Maintenance Record'),
                    'route' => route('admin.equipment.maintenance.print', $maintenanceRecord),
                ],
            ],
        ])
    </div>
@endsection
