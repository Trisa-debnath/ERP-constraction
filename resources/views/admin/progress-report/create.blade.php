@extends('admin.layouts.master')

@section('title', __('Create Progress Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Progress Reports'), 'url' => route('admin.progress-reports.index')]]" current="{{ __('Create Progress Report') }}" />
@endpush

@section('content')
    @can('admin.progress-reports.store')
        <div class="page__body p-6 space-y-6">
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <div>
                        <h1 class="text-[22px] font-bold text-[#0F1B2D]">{{ __('Create Progress Report') }}</h1>
                        <p class="text-[#8D9BAD] mt-1">{{ __('Create a draft report for the selected site, keep refining it, and submit it when the team is ready for review.') }}</p>
                    </div>

                    @include('admin.progress-report.partials.form', [
                        'action' => route('admin.progress-reports.store'),
                        'method' => 'POST',
                        'submitText' => __('Save Draft'),
                    ])
                </div>

                <div class="col-span-12 lg:col-span-4 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Recent Reports') }}</h3>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Use recent site-wise reports as a quick reference while preparing this draft.') }}</p>

                    <div class="mt-4 space-y-3">
                        @forelse ($latestReports as $latestReport)
                            <a href="{{ route('admin.progress-reports.show', $latestReport) }}" class="block rounded-2xl border border-[#E2E6EA] px-4 py-3 hover:bg-[#FAFBFC]">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-[#0F1B2D]">{{ $latestReport->report_number }}</p>
                                        <p class="text-sm text-[#8D9BAD] mt-1">{{ $latestReport->site?->site_name }} · {{ $latestReport->report_date?->format('d M Y') }}</p>
                                    </div>
                                    <span class="text-xs font-semibold uppercase tracking-[0.08em] text-[#475467]">
                                        {{ \App\Enums\ProgressReportStatus::options()[$latestReport->status->value] ?? $latestReport->status->value }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center">
                                <p class="text-[#0F1B2D] font-semibold">{{ __('No reports available yet.') }}</p>
                                <p class="text-sm text-[#8D9BAD] mt-2">{{ __('The first saved draft or approved report will appear here for future reference.') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
