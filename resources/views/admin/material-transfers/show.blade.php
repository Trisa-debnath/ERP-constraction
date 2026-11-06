@extends('admin.layouts.master')

@section('title', __('Material Transfer Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Material Transfer Details') }}" />
@endpush

@section('content')
    @php
        $dispatchToken = old('action_token', (string) \Illuminate\Support\Str::uuid());
        $receiveToken = old('action_token', (string) \Illuminate\Support\Str::uuid());
    @endphp
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $transfer->transfer_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Status') }}: <span class="capitalize">{{ str_replace('_', ' ', $transfer->status?->value ?? $transfer->status) }}</span></p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @if ($canEdit)
                    @can('admin.material-transfers.edit')
                        <a href="{{ route('admin.material-transfers.edit', $transfer) }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                            {{ __('Edit Draft') }}
                        </a>
                    @endcan
                    @can('admin.material-transfers.submit')
                        <form action="{{ route('admin.material-transfers.submit', $transfer) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                                {{ __('Submit for Approval') }}
                            </button>
                        </form>
                    @endcan
                @endif
                @if ($canCancel)
                    @can('admin.material-transfers.cancel')
                        <form action="{{ route('admin.material-transfers.cancel', $transfer) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full border border-[#FECACA] text-[#B91C1C] inline-flex items-center">
                                {{ __('Cancel Transfer') }}
                            </button>
                        </form>
                    @endcan
                @endif
                @if ($canClose)
                    @can('admin.material-transfers.close')
                        <form action="{{ route('admin.material-transfers.close', $transfer) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#0F172A] text-white inline-flex items-center">
                                {{ __('Complete Transfer') }}
                            </button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Source') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $transfer->sourceSite?->site_name }}</div>
                <div class="text-sm text-[#64748B] mt-1">{{ $transfer->sourceStore?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Destination') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $transfer->destinationSite?->site_name }}</div>
                <div class="text-sm text-[#64748B] mt-1">{{ $transfer->destinationStore?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requested By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $transfer->requester?->name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Transfer Date') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $transfer->transfer_date?->format('d M Y') ?: '—' }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4 text-sm">
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Approved By') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $transfer->approver?->name ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Dispatched By') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $transfer->dispatcher?->name ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Received By') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $transfer->receiver?->name ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Completed By') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $transfer->completer?->name ?: '—' }}</div>
                </div>
            </div>
            @if ($transfer->remarks)
                <div class="mt-4 text-sm text-[#475467] whitespace-pre-line">{{ $transfer->remarks }}</div>
            @endif
            @if (($activeApprovalRequest ?? null)?->currentStep)
                <div class="mt-3 text-sm text-[#64748B]">
                    {{ __('Current approval step') }}: {{ $activeApprovalRequest->currentStep->step_name }}
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1400px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('Requested') }}</th>
                            <th class="px-5 py-4">{{ __('Approved') }}</th>
                            <th class="px-5 py-4">{{ __('Remaining to Dispatch') }}</th>
                            <th class="px-5 py-4">{{ __('Dispatched') }}</th>
                            <th class="px-5 py-4">{{ __('Received') }}</th>
                            <th class="px-5 py-4">{{ __('Damaged') }}</th>
                            <th class="px-5 py-4">{{ __('Missing') }}</th>
                            <th class="px-5 py-4">{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transfer->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->quantity_requested }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_approved }}</td>
                                <td class="px-5 py-4">{{ $item->remainingApprovedToDispatch() }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_dispatched }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_received }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_damaged }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_missing }}</td>
                                <td class="px-5 py-4">{{ $item->remarks ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($canApprove)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Approval Action') }}</h2>
                @can('admin.material-transfers.approve')
                    <form action="{{ route('admin.material-transfers.approve', $transfer) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-12 gap-4">
                            @foreach ($transfer->items as $item)
                                <input type="hidden" name="items[{{ $loop->index }}][material_transfer_item_id]" value="{{ $item->id }}">
                                <div class="col-span-12 md:col-span-4">
                                    <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][requested_quantity]'" :label="__('Requested')" :value="$item->quantity_requested" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <x-form.input :name="'items['.$loop->index.'][quantity_approved]'" :label="__('Approved Quantity')" :value="old('items.'.$loop->index.'.quantity_approved', $item->quantity_requested)" />
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Line Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                                </div>
                            @endforeach
                            <x-form.textarea name="remarks" :label="__('Approval Remarks')" :value="old('remarks')" col="col-span-12" />
                        </div>
                        <div class="flex items-center justify-end gap-3">
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#16A34A] text-white inline-flex items-center">{{ __('Approve Transfer') }}</button>
                        </div>
                    </form>
                @endcan

                @can('admin.material-transfers.reject')
                    <form action="{{ route('admin.material-transfers.reject', $transfer) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" :label="__('Rejection Remarks')" :value="null" col="col-span-12" req="true" />
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white inline-flex items-center">{{ __('Reject Transfer') }}</button>
                    </form>
                @endcan
            </div>
        @endif

        @if ($canDispatch)
            @can('admin.material-transfers.dispatch')
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Dispatch Posting') }}</h2>
                    <form action="{{ route('admin.material-transfers.dispatch', $transfer) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action_token" value="{{ $dispatchToken }}">
                        <x-form.textarea name="remarks" :label="__('Dispatch Remarks')" :value="old('remarks')" col="col-span-12" />
                        <div class="grid grid-cols-12 gap-4">
                            @foreach ($transfer->items as $item)
                                <input type="hidden" name="items[{{ $loop->index }}][material_transfer_item_id]" value="{{ $item->id }}">
                                <div class="col-span-12 md:col-span-4">
                                    <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][remaining_dispatch]'" :label="__('Remaining Approved')" :value="$item->remainingApprovedToDispatch()" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <x-form.input :name="'items['.$loop->index.'][quantity_dispatched]'" :label="__('Dispatch Now')" :value="old('items.'.$loop->index.'.quantity_dispatched', '0.000')" />
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Line Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-end gap-3">
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Post Dispatch') }}</button>
                        </div>
                    </form>
                </div>
            @endcan
        @endif

        @if ($canReceive)
            @can('admin.material-transfers.receive')
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Receipt and Discrepancy Posting') }}</h2>
                    <form action="{{ route('admin.material-transfers.receive', $transfer) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action_token" value="{{ $receiveToken }}">
                        <div class="grid grid-cols-12 gap-4">
                            <x-form.textarea name="remarks" :label="__('Receipt Remarks')" :value="old('remarks')" col="col-span-12 md:col-span-8" />
                            <div class="col-span-12 md:col-span-4 space-y-2 mb-6">
                                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Receipt Evidence') }}</label>
                                <input type="file" name="evidence_files[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A]">
                                <x-input-error :messages="$errors->get('evidence_files')" class="mt-1" />
                                <x-input-error :messages="$errors->get('evidence_files.*')" class="mt-1" />
                                <p class="text-xs text-[#8D9BAD]">{{ __('You can select multiple files.') }}</p>
                            </div>
                            <x-form.select2
                                name="evidence_folder_id"
                                :label="__('Evidence Folder')"
                                :options="$evidenceFolderOptions"
                                :selected="old('evidence_folder_id', $defaultEvidenceFolderId)"
                                :placeholder="__('Select folder')"
                                col="col-span-12 md:col-span-4"
                            />
                            <x-form.select2
                                name="evidence_category_id"
                                :label="__('Evidence Category')"
                                :options="$evidenceCategoryOptions"
                                :selected="old('evidence_category_id')"
                                :placeholder="__('Select category')"
                                col="col-span-12 md:col-span-4"
                            />
                            <x-form.input
                                name="evidence_purpose"
                                :label="__('Evidence Purpose')"
                                :value="old('evidence_purpose', 'transfer_receipt_evidence')"
                                :placeholder="__('e.g. receipt photos or documents')"
                                col="col-span-12 md:col-span-4"
                            />
                        </div>
                        <div class="grid grid-cols-12 gap-4">
                            @foreach ($transfer->items as $item)
                                <input type="hidden" name="items[{{ $loop->index }}][material_transfer_item_id]" value="{{ $item->id }}">
                                <div class="col-span-12 md:col-span-3">
                                    <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][remaining_transit]'" :label="__('Remaining Dispatched')" :value="$item->remainingDispatchedToAccount()" disabled="true" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][quantity_received]'" :label="__('Received')" :value="old('items.'.$loop->index.'.quantity_received', '0.000')" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][quantity_damaged]'" :label="__('Damaged')" :value="old('items.'.$loop->index.'.quantity_damaged', '0.000')" />
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <x-form.input :name="'items['.$loop->index.'][quantity_missing]'" :label="__('Missing')" :value="old('items.'.$loop->index.'.quantity_missing', '0.000')" />
                                </div>
                                <div class="col-span-12 md:col-span-1">
                                    <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-end gap-3">
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#2563EB] text-white inline-flex items-center">{{ __('Post Receipt') }}</button>
                        </div>
                    </form>
                </div>
            @endcan
        @endif

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Transfer Timeline') }}</h2>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Every status change and stock-handling action is logged here.') }}</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($transfer->events as $event)
                    <div class="rounded-2xl border border-[#E2E6EA] p-4">
                        <div class="flex items-center justify-between gap-4 flex-wrap">
                            <div>
                                <div class="font-semibold text-[#0F172A]">{{ str($event->event_type ?: $event->to_status?->value)->replace('_', ' ')->title() }}</div>
                                <div class="text-sm text-[#8D9BAD]">
                                    {{ $event->actor?->name ?: __('System') }} · {{ $event->action_at?->format('d M Y, h:i A') }}
                                </div>
                            </div>
                            <div class="text-sm text-[#475467]">
                                {{ $event->from_status ? str($event->from_status->value)->replace('_', ' ')->title() : __('Start') }} → {{ str($event->to_status?->value)->replace('_', ' ')->title() }}
                            </div>
                        </div>
                        @if ($event->remarks)
                            <div class="mt-3 text-sm text-[#475467]">{{ $event->remarks }}</div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                        {{ __('No transfer events have been logged yet.') }}
                    </div>
                @endforelse
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $transfer,
            'multiple' => true,
            'siteId' => $transfer->destination_site_id,
            'uploadRoute' => route('admin.material-transfers.attachments.store', $transfer),
            'uploadPermission' => 'admin.material-transfers.attachments.store',
            'destroyPermission' => 'admin.material-transfers.attachments.destroy',
            'destroyRouteFactory' => fn ($attachment) => route('admin.material-transfers.attachments.destroy', [$transfer, $attachment]),
        ])
    </div>
@endsection
