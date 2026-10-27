@extends('admin.layouts.master')

@section('title', __('Generate Weekly Payroll'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Generate Payroll') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Generate Weekly Payroll') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Pick a site and the payroll date range (From Date and To Date).') }}</p>
        </div>

        @can('admin.labour.payrolls.store')
            <form action="{{ route('admin.labour.payrolls.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <div class="grid grid-cols-12 gap-6">
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites" req="true" />
                        <x-form.date-picker name="from_date" label="{{ __('From Date') }}" :value="now()->toDateString()" req="true" />
                        <x-form.date-picker name="to_date" label="{{ __('To Date') }}" :value="now()->toDateString()" req="true" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.labour.payrolls.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                    <button type="submit" class="h-12 px-7 rounded-full border border-[#FF6A00] bg-[#FFFBEB] text-[#FF6A00] hover:bg-[#FF6A00] hover:text-white inline-flex items-center">{{ __('Generate') }}</button>
                </div>
            </form>
        @endcan
    </div>
@endsection
