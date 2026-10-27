@extends('admin.layouts.master')

@section('title', 'Edit Role')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'System', 'url' => route('admin.dashboard.index')],
        ['label' => 'Roles & Permissions', 'url' => route('admin.roles.index')],
    ]" current="Edit Role" />
@endsection

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Role') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update role details and permissions') }}</p>
            </div>
        </div>

        @include('admin.role.partials.form', [
            'action' => route('admin.roles.update', $role->id),
            'method' => 'PUT',
            'submitText' => __('Update Role'),
            'permissionsGrouped' => $permissionsGrouped,
            'selectedPermissionIds' => old('permissions', $selectedPermissionIds),
            'role' => $role,
            'isSystemLocked' => $isSystemLocked,
        ])
    </div>
@endsection
