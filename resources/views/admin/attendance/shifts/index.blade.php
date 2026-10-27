@extends('admin.layouts.master')

@section('title', __('Attendance Shifts'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Attendance Shifts') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Attendance Shifts') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Define the working windows used to calculate standard and overtime minutes.') }}</p>
            </div>
            @can('admin.attendance.shifts.store')
                <x-button.create text="{{ __('Add Shift') }}" :url="route('admin.attendance.shifts.create')" />
            @endcan
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            @forelse ($shifts as $shift)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-[#8D9BAD]">{{ $shift->code }}</p>
                            <h2 class="text-xl font-semibold text-[#0F172A] mt-1">{{ $shift->name }}</h2>
                            <p class="text-sm text-[#64748B] mt-2">
                                {{ $shift->start_time }} - {{ $shift->end_time }} · {{ __('Break') }} {{ $shift->break_minutes }} {{ __('min') }} · {{ __('Grace') }} {{ $shift->grace_minutes }} {{ __('min') }}
                            </p>
                        </div>
                        @can('admin.attendance.shifts.update')
                            <a href="{{ route('admin.attendance.shifts.edit', $shift) }}" class="text-sm font-medium text-[#D9AE00] hover:text-[#B88400]">
                                {{ __('Edit') }}
                            </a>
                        @endcan
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $shift->status?->value === 'active' ? 'bg-[#ECFDF3] text-[#027A48]' : 'bg-[#F2F4F7] text-[#475467]' }}">
                            {{ $statuses[$shift->status?->value ?? 'inactive'] ?? ucfirst($shift->status?->value ?? 'inactive') }}
                        </span>
                        <span class="text-sm text-[#8D9BAD]">{{ trans_choice(':count record|:count records', $shift->attendance_records_count, ['count' => $shift->attendance_records_count]) }}</span>
                    </div>

                    @if ($shift->remarks)
                        <p class="mt-4 text-sm text-[#475467]">{{ $shift->remarks }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-dashed border-[#D0D5DD] p-8 text-center xl:col-span-2">
                    <p class="text-[#8D9BAD]">{{ __('No attendance shifts have been created yet.') }}</p>
                </div>
            @endforelse
        </div>

        {{ $shifts->links() }}
    </div>
@endsection
