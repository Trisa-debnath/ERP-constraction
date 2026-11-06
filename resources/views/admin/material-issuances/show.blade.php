@extends('admin.layouts.master')

@section('title', __('Material Issue Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Material Issue Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $issueRequest->issue_request_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Status') }}: <span class="capitalize">{{ str_replace('_', ' ', $issueRequest->status?->value ?? $issueRequest->status) }}</span></p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.material-issuances.print', $issueRequest) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                    {{ __('Print') }}
                </a>
                @if ($canEdit)
                    <a href="{{ route('admin.material-issuances.edit', $issueRequest) }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                        {{ __('Edit Draft') }}
                    </a>
                    @can('admin.material-issuances.submit')
                        <form action="{{ route('admin.material-issuances.submit', $issueRequest) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                                {{ __('Submit to Site Manager') }}
                            </button>
                        </form>
                    @endcan
                @endif
                @if ($issueRequest->status === \App\Enums\MaterialIssueStatus::Issued)
                    @can('admin.material-issuances.close')
                        <form action="{{ route('admin.material-issuances.close', $issueRequest) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#0F172A] text-white inline-flex items-center">
                                {{ __('Close Request') }}
                            </button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $issueRequest->site?->site_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Store') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $issueRequest->store?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requester') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $issueRequest->requester?->name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Receiver') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $issueRequest->receiver_name ?: $issueRequest->requestedForEmployee?->name ?: '—' }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4 text-sm">
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Planned Issue Date') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $issueRequest->issue_date?->format('d M Y') ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Confirmation Receipt') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $issueRequest->confirmation_receipt_number ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Site Manager') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $issueRequest->siteManagerApprover?->name ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Office Admin') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $issueRequest->officeAdminConfirmer?->name ?: '—' }}</div>
                </div>
            </div>
            <div class="mt-4 text-sm text-[#475467] whitespace-pre-line">{{ $issueRequest->purpose_of_use }}</div>
            @if ($issueRequest->remarks)
                <div class="mt-3 text-sm text-[#64748B]">{{ $issueRequest->remarks }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1280px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('Requested') }}</th>
                            <th class="px-5 py-4">{{ __('Approved') }}</th>
                            <th class="px-5 py-4">{{ __('Confirmed') }}</th>
                            <th class="px-5 py-4">{{ __('Issued') }}</th>
                            <th class="px-5 py-4">{{ __('Returned') }}</th>
                            <th class="px-5 py-4">{{ __('Net Issued') }}</th>
                            <th class="px-5 py-4">{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($issueRequest->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->quantity_requested }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_approved }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_confirmed }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_issued }}</td>
                                <td class="px-5 py-4">{{ $item->quantity_returned_total }}</td>
                                <td class="px-5 py-4">{{ $item->netIssued() }}</td>
                                <td class="px-5 py-4">{{ $item->remarks ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($canSiteManagerApprove)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Site Manager Approval') }}</h2>
                <form action="{{ route('admin.material-issuances.approve', $issueRequest) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-12 gap-4">
                        @foreach ($issueRequest->items as $item)
                            <input type="hidden" name="items[{{ $loop->index }}][material_issue_item_id]" value="{{ $item->id }}">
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
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#16A34A] text-white inline-flex items-center">{{ __('Approve and Forward') }}</button>
                    </div>
                </form>
                <form action="{{ route('admin.material-issuances.reject', $issueRequest) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <x-form.textarea name="remarks" :label="__('Rejection Remarks')" :value="null" col="col-span-12" req="true" />
                    <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white inline-flex items-center">{{ __('Reject Request') }}</button>
                </form>
            </div>
        @endif

        @if ($canOfficeConfirm)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Office Admin Confirmation') }}</h2>
                <form action="{{ route('admin.material-issuances.confirm', $issueRequest) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-12 gap-4">
                        @foreach ($issueRequest->items as $item)
                            <input type="hidden" name="items[{{ $loop->index }}][material_issue_item_id]" value="{{ $item->id }}">
                            <div class="col-span-12 md:col-span-4">
                                <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-2">
                                <x-form.input :name="'items['.$loop->index.'][quantity_approved_view]'" :label="__('Approved')" :value="$item->quantity_approved" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][quantity_confirmed]'" :label="__('Confirmed Quantity')" :value="old('items.'.$loop->index.'.quantity_confirmed', $item->quantity_approved)" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Line Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                            </div>
                        @endforeach
                        <x-form.textarea name="remarks" :label="__('Confirmation Remarks')" :value="old('remarks')" col="col-span-12" />
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Confirm Quantities') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if (in_array($issueRequest->status, [\App\Enums\MaterialIssueStatus::Confirmed, \App\Enums\MaterialIssueStatus::Issued], true) && auth()->user()->can('admin.material-issuances.issue'))
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Physical Issue Posting') }}</h2>
                <form action="{{ route('admin.material-issuances.issue', $issueRequest) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.input name="receiver_name" :label="__('Receiver Name')" :value="old('receiver_name', $issueRequest->receipt?->receiver_name ?: $issueRequest->receiver_name)" req="true" />
                        <x-form.select2
                            name="receiver_employee_id"
                            :label="__('Receiver Employee')"
                            :options="collect(['' => __('Select employee')])->merge($employees)->toArray()"
                            :selected="old('receiver_employee_id', $issueRequest->receipt?->receiver_employee_id ?: $issueRequest->requested_for_employee_id)"
                        />
                        <x-form.input name="issue_date" :label="__('Issue Date')" type="date" :value="old('issue_date', optional($issueRequest->receipt?->issue_date ?: $issueRequest->issue_date)->toDateString() ?: now()->toDateString())" req="true" />
                        <div class="col-span-12 md:col-span-4 space-y-2 mb-6">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Receiver Signature') }}</label>
                            <input type="file" name="receiver_signature" accept=".jpg,.jpeg,.png" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A]">
                            <x-input-error :messages="$errors->get('receiver_signature')" class="mt-1" />
                            @if ($issueRequest->receipt?->signatureAttachment)
                                <a href="{{ route('admin.attachments.download', $issueRequest->receipt->signatureAttachment) }}" class="text-sm text-[#F59E0B]">{{ __('Download current signature') }}</a>
                            @endif
                        </div>
                        <x-form.select2
                            name="signature_folder_id"
                            :label="__('Signature Folder')"
                            :options="$signatureFolderOptions"
                            :selected="old('signature_folder_id', $issueRequest->receipt?->signatureAttachment?->media_folder_id ?: $defaultSignatureFolderId)"
                            :placeholder="__('Select folder')"
                            col="col-span-12 md:col-span-4"
                        />
                        <x-form.select2
                            name="signature_category_id"
                            :label="__('Signature Category')"
                            :options="$signatureCategoryOptions"
                            :selected="old('signature_category_id', $issueRequest->receipt?->signatureAttachment?->media_category_id)"
                            :placeholder="__('Select category')"
                            col="col-span-12 md:col-span-4"
                        />
                        <x-form.textarea name="remarks" :label="__('Issue Remarks')" :value="old('remarks', $issueRequest->receipt?->remarks)" col="col-span-12" />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        @foreach ($issueRequest->items as $item)
                            <input type="hidden" name="items[{{ $loop->index }}][material_issue_item_id]" value="{{ $item->id }}">
                            <div class="col-span-12 md:col-span-4">
                                <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-2">
                                <x-form.input :name="'items['.$loop->index.'][remaining]'" :label="__('Remaining to Issue')" :value="$item->remainingConfirmedToIssue()" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][quantity_issued]'" :label="__('Issue Now')" :value="old('items.'.$loop->index.'.quantity_issued', '0.000')" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Line Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#059669] text-white inline-flex items-center">{{ __('Post Physical Issue') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if ($issueRequest->status === \App\Enums\MaterialIssueStatus::Issued && auth()->user()->can('admin.material-issuances.return'))
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Unused Material Return') }}</h2>
                <form action="{{ route('admin.material-issuances.return', $issueRequest) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.input name="return_date" :label="__('Return Date')" type="date" :value="old('return_date', now()->toDateString())" req="true" />
                        <x-form.textarea name="remarks" :label="__('Return Remarks')" :value="old('remarks')" col="col-span-12 md:col-span-8" />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        @foreach ($issueRequest->items as $item)
                            <input type="hidden" name="items[{{ $loop->index }}][material_issue_item_id]" value="{{ $item->id }}">
                            <div class="col-span-12 md:col-span-4">
                                <x-form.input :name="'items['.$loop->index.'][material_name]'" :label="__('Material')" :value="$item->material?->material_name" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-2">
                                <x-form.input :name="'items['.$loop->index.'][available_to_return]'" :label="__('Available to Return')" :value="$item->availableToReturn()" disabled="true" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][quantity_returned]'" :label="__('Return Now')" :value="old('items.'.$loop->index.'.quantity_returned', '0.000')" />
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <x-form.input :name="'items['.$loop->index.'][remarks]'" :label="__('Line Notes')" :value="old('items.'.$loop->index.'.remarks', $item->remarks)" />
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#2563EB] text-white inline-flex items-center">{{ __('Post Return') }}</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Issue Receipt') }}</h2>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('The physical issue receipt is generated once issuance starts and stays attached to this request.') }}</p>
                </div>
            </div>
            @if ($issueRequest->receipt)
                <div class="mt-4 rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="font-semibold text-[#0F172A]">{{ $issueRequest->receipt->receipt_number }}</div>
                    <div class="text-sm text-[#8D9BAD] mt-1">{{ $issueRequest->receipt->issue_date?->format('d M Y') }} · {{ $issueRequest->receipt->receiver_name }}</div>
                    @if ($issueRequest->receipt->signatureAttachment)
                        <a href="{{ route('admin.attachments.download', $issueRequest->receipt->signatureAttachment) }}" class="mt-3 inline-flex text-sm text-[#F59E0B]">{{ __('Download receiver signature') }}</a>
                    @endif
                </div>
            @else
                <div class="mt-4 rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                    {{ __('No issue receipt has been generated yet.') }}
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Unused Returns') }}</h2>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Every unused-material return is recorded separately and stocked back into inventory with an immutable ledger entry.') }}</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($issueRequest->returns as $returnRecord)
                    <div class="rounded-2xl border border-[#E2E6EA] p-4">
                        <div class="flex items-center justify-between gap-4 flex-wrap">
                            <div>
                                <div class="font-semibold text-[#0F172A]">{{ $returnRecord->return_number }}</div>
                                <div class="text-sm text-[#8D9BAD]">{{ $returnRecord->return_date?->format('d M Y') }} · {{ $returnRecord->returner?->name }}</div>
                            </div>
                            <div class="text-sm text-[#475467]">{{ $returnRecord->remarks ?: '—' }}</div>
                        </div>
                        <div class="mt-3 text-sm text-[#0F172A]">
                            {{ $returnRecord->items->map(fn ($item) => ($item->material?->material_name ?: __('Material')).' '.$item->quantity_returned)->join(', ') }}
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                        {{ __('No unused-material returns have been posted yet.') }}
                    </div>
                @endforelse
            </div>
        </div>

        @include('admin.printable-documents.panel', [
            'source' => $issueRequest,
            'sourceType' => $printableSourceType,
            'templates' => collect($printableTemplates)->map(fn ($template) => [
                'label' => $template['label'],
                'route' => route('admin.material-issuances.print', array_filter([
                    'materialIssueRequest' => $issueRequest,
                    'template' => $template['template'] === 'material_issue_confirmation_receipt' ? 'material_issue_confirmation_receipt' : null,
                ])),
            ])->all(),
        ])
    </div>
@endsection
