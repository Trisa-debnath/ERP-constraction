@extends('admin.layouts.master')

@section('title', __('Edit Employee'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Admin Employees'), 'url' => route('admin.admin-employee.index')]]"
                  current="{{ __('Edit Employee') }}" />
@endpush

@section('content')
    <div class="page__body p-4 lg:p-6">

        {{-- Header --}}
        <div class="header flex items-center justify-between mb-6 lg:mb-10 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Employee') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update employee account details.') }}</p>
            </div>
            <a href="{{ route('admin.admin-employee.index') }}"
               class="px-6 h-12 flex items-center justify-center rounded-[100px] border border-[#E2E6EA] text-[#8D9BAD] font-medium transition-all hover:bg-[#F1F3F5]">
                {{ __('Back to List') }}
            </a>
        </div>

        <section class="page-body-area">
            <form action="{{ route('admin.admin-employee.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-12 gap-6">

                    {{-- Main fields --}}
                    <div class="col-span-12 lg:col-span-8">
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-blue-600 rounded-full"></span>
                                {{ __('Employee Information') }}
                            </h3>

                            <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">

                                <x-form.input label="{{ __('Full Name') }}" name="name"
                                              :value="old('name', $user->name)"
                                              placeholder="{{ __('Enter full name') }}"
                                              :req="true"
                                              col="col-span-12 md:col-span-6" />

                                <x-form.input label="{{ __('Email Address') }}" name="email"
                                              :value="old('email', $user->email)"
                                              type="email"
                                              placeholder="admin@example.com"
                                              :req="true"
                                              col="col-span-12 md:col-span-6" />

                                <x-form.input label="{{ __('Password') }}" name="password"
                                              type="password"
                                              placeholder="{{ __('Leave blank to keep current password') }}"
                                              col="col-span-12 md:col-span-6" />

                                <x-form.select2 label="{{ __('Role') }}" name="role"
                                                :req="true"
                                                :options="$roles->pluck('name', 'name')->mapWithKeys(fn($n) => [$n => ucfirst($n)])->toArray()"
                                                :selected="old('role', $user->roles->first()?->name)"
                                                placeholder="{{ __('Select a Role') }}"
                                                col="col-span-12 md:col-span-6" />

                                <x-form.select2 label="{{ __('Account Status') }}" name="is_active"
                                                :req="true"
                                                :options="['1' => __('Active'), '0' => __('Inactive')]"
                                                :selected="old('is_active', (string)(int)$user->is_active)"
                                                placeholder="{{ __('Select Status') }}"
                                                col="col-span-12 md:col-span-6" />

                            </div>
                        </div>
                    </div>

                    {{-- Sidebar: photo + submit --}}
                    <div class="col-span-12 lg:col-span-4 space-y-6">

                        {{-- Profile photo --}}
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-4 flex items-center gap-2">
                                <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                                {{ __('Profile Photo') }}
                            </h3>
                            <x-form.image-upload name="profile_photo" title="{{ __('Profile Photo') }}"
                                subtitle="{{ __('PNG, JPG · 2MB max') }}" col="col-span-12"
                                :current-image="$user->profile_photo ?? null" />
                        </div>

                        {{-- Submit --}}
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6 flex flex-col gap-3">
                            <button type="submit"
                                    class="w-full h-10 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-xs transition-all text-sm">
                                {{ __('Save Changes') }}
                            </button>
                            <a href="{{ route('admin.admin-employee.index') }}"
                               class="w-full h-12 flex items-center justify-center border border-[#E2E6EA] text-[#8D9BAD] font-medium rounded-[100px] hover:bg-[#F1F3F5] transition-all">
                                {{ __('Cancel') }}
                            </a>
                        </div>

                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
