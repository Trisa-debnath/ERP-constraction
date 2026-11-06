@extends('admin.layouts.master')

@section('title', __('Labourer Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Labourer Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $labourer->name }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $labourer->labour_code }}</p>
            </div>
            @can('admin.labour.labourers.update')
                <a href="{{ route('admin.labour.labourers.edit', $labourer) }}"
                    class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                    {{ __('Edit') }}
                </a>
            @endcan
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 text-sm">
                <div><div class="text-[#8D9BAD]">{{ __('ID No') }}</div><div class="font-semibold">{{ $labourer->id_no ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('KRA PIN') }}</div><div class="font-semibold">{{ $labourer->kra_pin ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Profession') }}</div><div class="font-semibold">{{ $labourer->profession ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Skill Type') }}</div><div class="font-semibold">{{ ucwords($labourer->skill_type?->value ?? '—') }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Phone') }}</div><div class="font-semibold">{{ $labourer->phone ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Daily Rate') }}</div><div class="font-semibold">{{ number_format((float) $labourer->daily_rate, 2) }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Assigned Site') }}</div><div class="font-semibold">{{ $labourer->site?->site_name ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Status') }}</div><div class="font-semibold">{{ ucwords($labourer->status?->value ?? '—') }}</div></div>
            </div>
        </div>
    </div>
@endsection
