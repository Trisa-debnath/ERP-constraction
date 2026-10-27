@extends('admin.layouts.master')

@section('title', __('Edit Progress Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Progress Reports'), 'url' => route('admin.progress-reports.index')], ['label' => $report->report_number, 'url' => route('admin.progress-reports.show', $report)]]" current="{{ __('Edit Progress Report') }}" />
@endpush

@section('content')
    @can('admin.progress-reports.update')
        <div class="page__body p-6 space-y-6">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-[22px] font-bold text-[#0F1B2D]">{{ __('Edit Progress Report') }}</h1>
                    <span class="inline-flex items-center rounded-full bg-[#FFF7E8] px-3 py-1 text-xs font-semibold text-[#B45309]">
                        {{ __('Revision #:number', ['number' => $report->revision_number]) }}
                    </span>
                </div>
                <p class="text-[#8D9BAD] mt-1">{{ $report->report_number }} · {{ $report->site?->site_name }}</p>
            </div>

            @include('admin.progress-report.partials.form', [
                'action' => route('admin.progress-reports.update', $report),
                'method' => 'PUT',
                'submitText' => __('Update Draft'),
            ])
        </div>
    @endcan
@endsection
