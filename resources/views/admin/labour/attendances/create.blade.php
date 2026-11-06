@extends('admin.layouts.master')

@section('title', __('Record Attendance'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Record Attendance') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Record Attendance') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Mark a labourer present for a given day.') }}</p>
        </div>

        @can('admin.labour.attendances.store')
            <form action="{{ route('admin.labour.attendances.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <div class="grid grid-cols-12 gap-6">
                        <x-form.select2 name="labour_id" label="{{ __('Labourer') }}" :options="$labourers" req="true" />
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites" req="true" />
                        <x-form.date-picker name="work_date" label="{{ __('Work Date') }}" :value="now()->toDateString()" req="true" />
                        <x-form.select2 name="present" label="{{ __('Status') }}" :options="['1' => __('Present'), '0' => __('Absent')]" selected="1" req="true" />
                        <x-form.input name="day_value" type="number" step="0.5" label="{{ __('Day Value (1 or 0.5)') }}" value="1" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.labour.attendances.index') }}" class="h-10 px-5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 inline-flex items-center text-sm font-medium transition">{{ __('Cancel') }}</a>
                    <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">{{ __('Save Attendance') }}</button>
                </div>
            </form>
        @endcan
    </div>
@endsection
