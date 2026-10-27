@extends('admin.layouts.master')

@section('title', 'Create Role')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'System', 'url' => route('admin.dashboard.index')],
        ['label' => 'Roles & Permissions', 'url' => route('admin.roles.index')],
    ]" current="Create Role" />
@endsection

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Role') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Create a role and assign module permissions') }}
                </p>
            </div>
        </div>

        @include('admin.role.partials.form', [
            'action' => route('admin.roles.store'),
            'method' => 'POST',
            'submitText' => __('Create Role'),
            'permissionsGrouped' => $permissionsGrouped,
            'selectedPermissionIds' => old('permissions', []),
            'role' => null,
            'isSystemLocked' => false,
        ])
    </div>
@endsection
