@extends('admin.layouts.master')

@section('title', __('Employee Profile'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Employees'), 'url' => route('admin.employees.index')]]" current="{{ __('Employee Profile') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $employee->name }}</h1>
                    <p class="text-[#8D9BAD] mt-1">{{ $employee->employee_number }} · {{ $employee->designation?->name ?? __('No designation') }}</p>
                </div>
                @include('admin.employee.partials.status', ['employee' => $employee])
            </div>

            <div class="grid grid-cols-12 gap-6 mt-6">
                <div class="col-span-12 md:col-span-3">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Department') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $employee->department?->name ?? '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Primary Site') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $employee->assignedSite?->site_name ?? '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Joined') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $employee->join_date?->format('d M Y') ?? '—' }}</p>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <p class="text-sm text-[#8D9BAD] uppercase">{{ __('Login User') }}</p>
                    <p class="text-[#0F1B2D] font-semibold mt-1">{{ $employee->user?->email ?? __('No linked user') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Contact Details') }}</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Email') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->email ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Phone') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Address') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->address ?? '—' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Emergency Contact') }}</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Name') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->emergency_contact_name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Phone') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->emergency_contact_phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD] uppercase">{{ __('Leaving Date') }}</p>
                        <p class="text-[#0F1B2D] font-medium mt-1">{{ $employee->leaving_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Assignment Timeline') }}</h3>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Historical site assignments are preserved in chronological order.') }}</p>
                </div>
                @can('admin.employees.update')
                    <a href="{{ route('admin.employees.assignments.edit', $employee) }}" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5 inline-flex items-center">
                        {{ __('Manage Timeline') }}
                    </a>
                @endcan
            </div>

            <div class="space-y-3">
                @forelse ($employee->siteAssignments as $assignment)
                    <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <div>
                                <p class="font-semibold text-[#0F1B2D]">
                                    {{ $assignment->site?->site_name ?? '—' }}
                                    @if ($assignment->is_primary)
                                        <span class="ml-2 text-xs font-semibold text-[#B45309] bg-[#FFF7ED] px-2 py-1 rounded-full">{{ __('Primary') }}</span>
                                    @endif
                                </p>
                                <p class="text-sm text-[#8D9BAD] mt-1">{{ $assignment->designation?->name ?? $employee->designation?->name ?? __('No designation') }}</p>
                            </div>
                            <p class="text-sm text-[#8D9BAD]">
                                {{ $assignment->assigned_from?->format('d M Y') }} - {{ $assignment->assigned_to?->format('d M Y') ?? __('Present') }}
                            </p>
                        </div>
                        @if ($assignment->remarks)
                            <p class="text-sm text-[#475467] mt-2">{{ $assignment->remarks }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-[#8D9BAD]">{{ __('No site assignments recorded yet.') }}</p>
                @endforelse
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $employee,
            'multiple' => true,
            'siteId' => $employee->assigned_site_id,
            'uploadRoute' => route('admin.employees.attachments.store', $employee),
            'destroyRouteFactory' => fn ($attachment) => route('admin.employees.attachments.destroy', [$employee, $attachment]),
            'uploadPermission' => 'admin.employees.attachments.store',
            'destroyPermission' => 'admin.employees.attachments.destroy',
        ])
    </div>
@endsection
