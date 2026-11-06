@extends('admin.layouts.master')

@section('title', __('Equipment Movement Details'))

@push('breadcrumb')
    <x-breadcrumb
        :items="[
            ['label' => __('Equipment Register'), 'url' => route('admin.equipment.assets.index')],
            ['label' => $equipment->equipment_name, 'url' => route('admin.equipment.assets.show', $equipment)],
        ]"
        current="{{ __('Movement Details') }}"
    />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation') --}}

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $movement->movement_number }}</h1>
                    <p class="text-[#8D9BAD] mt-1">{{ $movement->scenarioLabel() }} · {{ $equipment->equipment_name }} ({{ $equipment->equipment_code }})</p>
                    <p class="text-[#64748B] mt-2 text-sm">{{ __('Current Movement Status') }}: <span class="font-semibold capitalize text-[#0F172A]">{{ str($movement->status?->value ?? $movement->status)->replace('_', ' ') }}</span></p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="inline-flex rounded-full bg-[#F8FAFC] px-4 py-2 text-sm font-medium text-[#475467] border border-[#E2E8F0] capitalize">
                        {{ str($movement->status?->value ?? $movement->status)->replace('_', ' ') }}
                    </span>
                    <a href="{{ route('admin.equipment.movements.print', [$equipment, $movement]) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                        {{ __('Print') }}
                    </a>
                    @if ($canSubmit)
                        <form action="{{ route('admin.equipment.movements.submit', [$equipment, $movement]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                                {{ __('Submit for Approval') }}
                            </button>
                        </form>
                    @endif
                    @if ($canCancel)
                        <form action="{{ route('admin.equipment.movements.cancel', [$equipment, $movement]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full border border-[#FECACA] text-[#B91C1C] inline-flex items-center">
                                {{ __('Cancel') }}
                            </button>
                        </form>
                    @endif
                    @if ($canDispatch)
                        <form action="{{ route('admin.equipment.movements.dispatch', [$equipment, $movement]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">
                                {{ __('Mark In Transit') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-12 gap-4 mt-6">
                <div class="col-span-12 md:col-span-3 bg-[#FAFBFC] rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-sm text-[#8D9BAD]">{{ __('Source Site') }}</div>
                    <div class="font-semibold text-[#0F172A] mt-2">{{ $movement->sourceSite?->site_name ?? __('Unassigned') }}</div>
                    <div class="text-sm text-[#64748B] mt-1">{{ $movement->sourceStore?->store_name ?? __('No store selected') }}</div>
                </div>
                <div class="col-span-12 md:col-span-3 bg-[#FAFBFC] rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-sm text-[#8D9BAD]">{{ __('Destination Site') }}</div>
                    <div class="font-semibold text-[#0F172A] mt-2">{{ $movement->destinationSite?->site_name ?? __('Central pool / return') }}</div>
                    <div class="text-sm text-[#64748B] mt-1">{{ $movement->destinationStore?->store_name ?? __('No store selected') }}</div>
                </div>
                <div class="col-span-12 md:col-span-3 bg-[#FAFBFC] rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-sm text-[#8D9BAD]">{{ __('Dispatch Time') }}</div>
                    <div class="font-semibold text-[#0F172A] mt-2">{{ $movement->movement_date?->format('d M Y') }} {{ $movement->movement_time }}</div>
                </div>
                <div class="col-span-12 md:col-span-3 bg-[#FAFBFC] rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-sm text-[#8D9BAD]">{{ __('Approval') }}</div>
                    <div class="font-semibold text-[#0F172A] mt-2">{{ $movement->approver?->name ?? __('Pending') }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Dispatch Snapshot') }}</h2>
                <div class="grid grid-cols-12 gap-4 text-sm">
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Working Status') }}</p>
                        <p class="mt-1 text-[#0F1B2D] capitalize">{{ str($movement->working_status?->value ?? $movement->working_status)->replace('_', ' ') }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Condition') }}</p>
                        <p class="mt-1 text-[#0F1B2D] capitalize">{{ str($movement->machine_condition?->value ?? $movement->machine_condition)->replace('_', ' ') }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Mileage') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ $movement->mileage_reading !== null ? number_format((float) $movement->mileage_reading, 2) : '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Hour Meter') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ $movement->hour_meter_reading !== null ? number_format((float) $movement->hour_meter_reading, 2) : '—' }}</p>
                    </div>
                    <div class="col-span-12">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Remarks') }}</p>
                        <p class="mt-1 text-[#0F1B2D] whitespace-pre-line">{{ $movement->remarks ?: '—' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Receipt Snapshot') }}</h2>
                <div class="grid grid-cols-12 gap-4 text-sm">
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Received By') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ $movement->receiver?->name ?? '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Received At') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ $movement->received_at?->format('d M Y, h:i A') ?: '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Arrival Status') }}</p>
                        <p class="mt-1 text-[#0F1B2D] capitalize">{{ $movement->receipt_working_status ? str($movement->receipt_working_status->value)->replace('_', ' ') : '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Arrival Condition') }}</p>
                        <p class="mt-1 text-[#0F1B2D] capitalize">{{ $movement->receipt_condition ? str($movement->receipt_condition->value)->replace('_', ' ') : '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Mileage Delta') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ data_get($movement->discrepancy_data, 'mileage_difference') !== null ? number_format((float) data_get($movement->discrepancy_data, 'mileage_difference'), 2) : '—' }}</p>
                    </div>
                    <div class="col-span-12 md:col-span-6">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Hour-Meter Delta') }}</p>
                        <p class="mt-1 text-[#0F1B2D]">{{ data_get($movement->discrepancy_data, 'hour_meter_difference') !== null ? number_format((float) data_get($movement->discrepancy_data, 'hour_meter_difference'), 2) : '—' }}</p>
                    </div>
                    <div class="col-span-12">
                        <p class="text-[#8D9BAD] uppercase">{{ __('Discrepancy Notes') }}</p>
                        <p class="mt-1 text-[#0F1B2D] whitespace-pre-line">{{ $movement->discrepancy_notes ?: '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($activeApprovalRequest?->currentStep)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 text-sm text-[#475467]">
                {{ __('Current approval step') }}: <span class="font-semibold text-[#0F172A]">{{ $activeApprovalRequest->currentStep->step_name }}</span>
            </div>
        @endif

        @if ($canApprove)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Approval Action') }}</h2>
                    <p class="mt-1 text-sm text-[#64748B]">
                        {{ __('Approve this movement step-by-step from here. After final approval, use Mark In Transit to dispatch the equipment.') }}
                    </p>
                </div>

                <form action="{{ route('admin.equipment.movements.approve', [$equipment, $movement]) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <x-form.textarea name="remarks" label="{{ __('Approval Remarks') }}" :value="old('remarks')" col="col-span-12" />
                    <div class="flex items-center justify-end gap-3">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#16A34A] text-white inline-flex items-center">
                            {{ $activeApprovalRequest?->status === \App\Enums\ApprovalRequestStatus::InProgress ? __('Approve and Forward') : __('Approve Step') }}
                        </button>
                    </div>
                </form>

                @if ($canReject)
                    <form action="{{ route('admin.equipment.movements.reject', [$equipment, $movement]) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" label="{{ __('Rejection Remarks') }}" :value="null" col="col-span-12" req="true" />
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white inline-flex items-center">
                            {{ __('Reject Movement') }}
                        </button>
                    </form>
                @endif

                @if ($canReturn)
                    <form action="{{ route('admin.equipment.movements.return', [$equipment, $movement]) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" label="{{ __('Return Remarks') }}" :value="null" col="col-span-12" req="true" />
                        <button type="submit" class="h-11 px-5 rounded-full border border-[#F59E0B] text-[#B45309] inline-flex items-center">
                            {{ __('Return for Revision') }}
                        </button>
                    </form>
                @endif
            </div>
        @endif

        @if ($canReceive)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Record Arrival') }}</h2>
                <form action="{{ route('admin.equipment.movements.receive', [$equipment, $movement]) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-4">
                    @csrf
                    @method('PATCH')
                    <x-form.input name="received_at" type="datetime-local" label="{{ __('Received At') }}" :value="now()->format('Y-m-d\\TH:i')" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="destination_store_id" label="{{ __('Arrival Store') }}" :options="$receiptStoreOptions" :selected="old('destination_store_id', $movement->destination_store_id)" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="receipt_condition" label="{{ __('Arrival Condition') }}" :options="\App\Enums\EquipmentCondition::options()" :selected="$equipment->condition_status?->value ?? $equipment->condition_status" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="receipt_working_status" label="{{ __('Arrival Working Status') }}" :options="\App\Enums\EquipmentStatus::options()" :selected="$equipment->working_status?->value ?? $equipment->working_status" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="receipt_location" label="{{ __('Arrival Location') }}" :value="$equipment->current_location" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="receipt_mileage_reading" type="number" step="0.01" min="0" label="{{ __('Arrival Mileage') }}" :value="$movement->mileage_reading" col="col-span-12 md:col-span-6" />
                    <x-form.input name="receipt_hour_meter_reading" type="number" step="0.01" min="0" label="{{ __('Arrival Hour Meter') }}" :value="$movement->hour_meter_reading" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="image_category_id" label="{{ __('Image Category') }}" :options="$imageCategoryOptions" :selected="old('image_category_id')" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="image_folder_id" label="{{ __('Image Folder') }}" :options="$imageFolderOptions" :selected="old('image_folder_id', $defaultImageFolderId)" col="col-span-12 md:col-span-6" />
                    <div class="col-span-12">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Arrival Images') }}</label>
                        <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-[14px] border border-[#E2E6EA] bg-white px-4 py-3 text-[15px] text-[#0D1828]">
                        <x-input-error :messages="$errors->get('images')" class="mt-1" />
                        <x-input-error :messages="$errors->get('images.*')" class="mt-1" />
                    </div>
                    <x-form.textarea name="discrepancy_notes" label="{{ __('Discrepancy Notes') }}" :value="old('discrepancy_notes')" col="col-span-12" />
                    <div class="col-span-12 flex justify-end">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Post Arrival') }}</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Movement Timeline') }}</h2>
            <div class="space-y-3">
                @forelse ($recentHistory as $history)
                    <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                        <p class="font-semibold text-[#0F1B2D]">{{ str($history->action_type)->replace('_', ' ')->title() }}</p>
                        <p class="text-sm text-[#8D9BAD] mt-1">{{ $history->changed_at?->format('d M Y, h:i A') }} · {{ $history->changedBy?->name ?? __('System') }}</p>
                        @if ($history->remarks)
                            <p class="text-sm text-[#475467] mt-2">{{ $history->remarks }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-[#8D9BAD]">{{ __('No movement-specific status history has been recorded yet.') }}</p>
                @endforelse
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $movement,
            'multiple' => true,
            'siteId' => $movement->destination_site_id ?? $movement->source_site_id,
            'uploadRoute' => route('admin.equipment.attachments.movements.store', [$equipment, $movement]),
            'destroyRouteFactory' => fn ($attachment) => route('admin.equipment.attachments.movements.destroy', [$equipment, $movement, $attachment]),
            'uploadPermission' => 'admin.equipment.attachments.movements.store',
            'destroyPermission' => 'admin.equipment.attachments.movements.destroy',
        ])

        @include('admin.printable-documents.panel', [
            'source' => $movement,
            'sourceType' => $printableSourceType,
            'templates' => collect($printableTemplates)->map(fn ($template) => [
                'label' => $template['label'],
                'route' => route('admin.equipment.movements.print', [
                    'equipment' => $equipment,
                    'movement' => $movement,
                    'template' => $template['template'],
                ]),
            ])->all(),
        ])
    </div>
@endsection
