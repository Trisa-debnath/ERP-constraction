@extends('admin.layouts.master')

@section('title', __('Activity Log Detail'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Activity Logs'), 'url' => route('admin.activity-logs.index')]]" current="{{ __('Detail') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Activity Detail') }}</h1>
                <p class="text-[#8D9BAD] text-base mt-1">{{ $activity->description }}</p>
            </div>

            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 md:col-span-6">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Actor') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $activity->causer?->name ?? __('System') }}</p>
                </div>
                <div class="col-span-12 md:col-span-6">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Event') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $activity->event ?: '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-6">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Created At') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $activity->created_at?->toDayDateTimeString() }}</p>
                </div>
                <div class="col-span-12 md:col-span-6">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Subject') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $activity->subject_type ?: '—' }}</p>
                </div>
                <div class="col-span-12">
                    <p class="text-sm text-[#8D9BAD] uppercase mb-2">{{ __('Properties') }}</p>
                    <pre class="bg-[#F8FAFC] border border-[#E2E6EA] rounded-xl p-4 text-sm text-[#0F1B2D] overflow-x-auto">{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>
    </div>
@endsection
