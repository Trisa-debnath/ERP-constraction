@extends('admin.layouts.master')

@section('title', __('Inventory Reports'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Inventory Reports') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Inventory Reports') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Open a dedicated materials report page with its own filters, datatable, export pipeline, and print layout.') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach ($reports as $report)
                <a href="{{ $report['route'] }}" class="group block rounded-3xl border border-[#E2E6EA] bg-white p-6 transition hover:border-[#FF6A00] hover:shadow-[0_20px_60px_rgba(15,23,42,0.08)]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-[#0F172A] group-hover:text-[#B45309]">{{ __($report['title']) }}</h2>
                            <p class="mt-2 text-sm leading-6 text-[#667085]">{{ __($report['description']) }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF7ED] text-[#C2410C]">→</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
