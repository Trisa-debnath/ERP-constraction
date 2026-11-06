@extends('admin.layouts.master')

@section('title', __('Approval Request Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Approval Request Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $approvalRequest->title }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $approvalRequest->request_number }} · {{ str_replace('_', ' ', $approvalRequest->status?->value ?? $approvalRequest->status) }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @can('admin.approvals.requests.print')
                    <a href="{{ route('admin.approvals.requests.print', $approvalRequest) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Print Summary') }}</a>
                @endcan
                @if (($approvalRequest->status?->value ?? $approvalRequest->status) === 'draft' || (($approvalRequest->status?->value ?? $approvalRequest->status) === 'returned' && auth()->id() === $approvalRequest->created_by))
                    @if (auth()->id() === $approvalRequest->created_by)
                        <a href="{{ route('admin.approvals.requests.edit', $approvalRequest) }}"
                            class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Edit') }}</a>
                        <form action="{{ route('admin.approvals.requests.submit', $approvalRequest) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs shadow-xs">{{ __('Submit') }}</button>
                        </form>
                    @endif
                @endif

                @if (in_array($approvalRequest->status?->value ?? $approvalRequest->status, ['submitted', 'in_progress', 'returned'], true))
                    @if (auth()->id() === $approvalRequest->created_by || auth()->user()?->isSuperAdministrator())
                        <form action="{{ route('admin.approvals.requests.cancel', $approvalRequest) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white">{{ __('Cancel') }}</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Workflow') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $approvalRequest->workflow?->name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site Context') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $approvalRequest->site?->site_name ?: __('No Site Context') }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requester') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $approvalRequest->creator?->name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Current Step') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $approvalRequest->currentStep?->step_name ?: '—' }}</div>
            </div>
        </div>

        @if ($approvalRequest->summary)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Summary') }}</h2>
                <p class="text-[#475569] mt-3 whitespace-pre-line">{{ $approvalRequest->summary }}</p>
            </div>
        @endif

        @if (($moduleActionUrl ?? null) && (($moduleManagedApproval ?? false) || ! ($canActOnCurrentStep ?? false)))
            <div class="bg-[#FFF7E8] rounded-2xl border border-[#FCD34D] p-6 flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold text-[#92400E]">
                        {{ ($moduleManagedApproval ?? false) ? __('Module Managed Approval') : __('Linked Module Record') }}
                    </h2>
                    <p class="text-sm text-[#B45309] mt-2">
                        {{ $moduleActionMessage ?? __('Open the linked module record to continue this workflow.') }}
                    </p>
                </div>
                <a href="{{ $moduleActionUrl }}" class="h-11 px-5 rounded-full bg-[#F59E0B] text-white inline-flex items-center">
                    {{ $moduleActionLabel ?? __('Open Record') }}
                </a>
            </div>
        @endif
        @if (($canActOnCurrentStep ?? false) === true)
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Take Action') }}</h2>
                <div class="grid grid-cols-12 gap-4">
                    <form action="{{ route('admin.approvals.requests.approve', $approvalRequest) }}" method="POST" class="col-span-12 md:col-span-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" label="{{ __('Approval Note') }}" :value="null" rows="3" col="col-span-12" />
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#16A34A] text-white inline-flex items-center">{{ __('Approve') }}</button>
                    </form>
                    <form action="{{ route('admin.approvals.requests.reject', $approvalRequest) }}" method="POST" class="col-span-12 md:col-span-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" label="{{ __('Reject Remarks') }}" :value="null" rows="3" col="col-span-12" req="true" />
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white inline-flex items-center" @disabled(! $approvalRequest->currentStep?->can_reject)>{{ __('Reject') }}</button>
                    </form>
                    <form action="{{ route('admin.approvals.requests.return', $approvalRequest) }}" method="POST" class="col-span-12 md:col-span-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <x-form.textarea name="remarks" label="{{ __('Return Remarks') }}" :value="null" rows="3" col="col-span-12" req="true" />
                        <button type="submit" class="h-11 px-5 rounded-full bg-[#F59E0B] text-white inline-flex items-center" @disabled(! $approvalRequest->currentStep?->can_return)>{{ __('Return') }}</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="px-6 py-5 border-b border-[#E2E6EA]">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Request Steps') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Step') }}</th>
                            <th class="px-5 py-4">{{ __('Approver Rule') }}</th>
                            <th class="px-5 py-4">{{ __('Permission') }}</th>
                            <th class="px-5 py-4">{{ __('Status') }}</th>
                            <th class="px-5 py-4">{{ __('Acted By') }}</th>
                            <th class="px-5 py-4">{{ __('Remarks') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($approvalRequest->steps as $step)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">{{ $step->step_order }}. {{ $step->step_name }}</td>
                                <td class="px-5 py-4">
                                    @if (($step->approver_type?->value ?? $step->approver_type) === 'user')
                                        {{ $step->user?->name ?: '—' }}
                                    @else
                                        {{ $step->role?->name ?: '—' }}
                                    @endif
                                </td>
                                <td class="px-5 py-4">{{ $step->requiredPermission?->name ?: '—' }}</td>
                                <td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $step->status?->value ?? $step->status) }}</td>
                                <td class="px-5 py-4">{{ $step->actor?->name ?: '—' }}</td>
                                <td class="px-5 py-4">{{ $step->remarks ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="px-6 py-5 border-b border-[#E2E6EA]">
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Approval History') }}</h2>
            </div>
            <div class="divide-y divide-[#E2E6EA]">
                @forelse ($approvalRequest->actions as $action)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between gap-4 flex-wrap">
                            <div>
                                <div class="font-semibold text-[#0f172a]">{{ ucfirst($action->decision?->value ?? $action->decision) }}</div>
                                <div class="text-sm text-[#8D9BAD]">{{ $action->actor?->name }} · {{ $action->action_at?->format('d M Y h:i A') }}</div>
                            </div>
                            <div class="text-sm text-[#475569]">{{ $action->requestStep?->step_name ?: __('Request lifecycle') }}</div>
                        </div>
                        @if ($action->remarks)
                            <p class="text-sm text-[#475569] mt-3 whitespace-pre-line">{{ $action->remarks }}</p>
                        @endif
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-[#8D9BAD]">{{ __('No approval history yet.') }}</div>
                @endforelse
            </div>
        </div>

        @include('admin.printable-documents.panel', [
            'source' => $approvalRequest,
            'sourceType' => $printableSourceType,
            'templates' => [
                [
                    'label' => __('Approval Summary'),
                    'route' => route('admin.approvals.requests.print', $approvalRequest),
                ],
            ],
        ])
    </div>
@endsection
