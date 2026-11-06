@extends('admin.layouts.master')

@section('title', __('Attendance Record'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Attendance Record') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $record->employee?->name }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $record->attendance_date?->format('d M Y') }} · {{ $record->site?->site_name }}</p>
            </div>
            @can('admin.attendance.records.update')
                <a href="{{ route('admin.attendance.records.edit', $record) }}" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                    {{ __('Correct Record') }}
                </a>
            @endcan
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 lg:col-span-2">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Attendance Snapshot') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-[#8D9BAD]">{{ __('Employee') }}:</span> <span class="text-[#0F172A]">{{ $record->employee?->name }} ({{ $record->employee?->employee_number }})</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Site') }}:</span> <span class="text-[#0F172A]">{{ $record->site?->site_name }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Shift') }}:</span> <span class="text-[#0F172A]">{{ $record->shift?->name ?? '—' }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Status') }}:</span> <span class="text-[#0F172A]">{{ \App\Enums\AttendanceStatus::options()[$record->status?->value] ?? $record->status?->value }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Check In') }}:</span> <span class="text-[#0F172A]">{{ $record->check_in_at?->format('d M Y h:i A') ?? '—' }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Check Out') }}:</span> <span class="text-[#0F172A]">{{ $record->check_out_at?->format('d M Y h:i A') ?? '—' }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Working Minutes') }}:</span> <span class="text-[#0F172A]">{{ $record->working_minutes ?? 0 }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Overtime Minutes') }}:</span> <span class="text-[#0F172A]">{{ $record->overtime_minutes ?? 0 }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Source') }}:</span> <span class="text-[#0F172A]">{{ \App\Enums\AttendanceSource::options()[$record->source?->value] ?? $record->source?->value }}</span></div>
                    <div><span class="text-[#8D9BAD]">{{ __('Recorded By') }}:</span> <span class="text-[#0F172A]">{{ $record->recorder?->name ?? '—' }}</span></div>
                </div>
                @if ($record->remarks)
                    <div class="mt-4 pt-4 border-t border-[#E2E6EA]">
                        <p class="text-xs uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Remarks') }}</p>
                        <p class="text-sm text-[#0F172A] mt-2">{{ $record->remarks }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Last Edit') }}</h2>
                <p class="text-sm text-[#475467]">{{ $record->editor?->name ?? __('No corrections yet.') }}</p>
                @if ($record->edit_reason)
                    <p class="text-sm text-[#8D9BAD] mt-3">{{ __('Reason') }}</p>
                    <p class="text-sm text-[#0F172A] mt-1">{{ $record->edit_reason }}</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Correction History') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-sm">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                            <th class="py-3 pr-4">{{ __('Changed At') }}</th>
                            <th class="py-3 pr-4">{{ __('Requester') }}</th>
                            <th class="py-3 pr-4">{{ __('Approver') }}</th>
                            <th class="py-3 pr-4">{{ __('Reason') }}</th>
                            <th class="py-3 pr-4">{{ __('Before / After') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($record->correctionHistory as $history)
                            <tr class="border-b border-[#F2F4F7] align-top">
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $history->changed_at?->format('d M Y h:i A') }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $history->requester?->name ?? '—' }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $history->approver?->name ?? '—' }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $history->reason }}</td>
                                <td class="py-4 pr-4 text-[#475467]">
                                    {{ $history->old_values['status'] ?? '—' }} → {{ $history->new_values['status'] ?? '—' }}<br>
                                    {{ $history->old_values['check_in_at'] ?? '—' }} → {{ $history->new_values['check_in_at'] ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-[#8D9BAD]">{{ __('No corrections recorded yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
