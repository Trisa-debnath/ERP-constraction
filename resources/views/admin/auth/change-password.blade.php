@extends('admin.layouts.master')

@section('title', __('Change Password'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Change Password') }}" />
@endpush

@section('content')
    <div class="page__body p-4 lg:p-6">
        <div class="header flex items-center justify-between mb-6 lg:mb-10 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Change Password') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ __('Set a strong password to keep your admin account secure.') }}
                </p>
            </div>
        </div>

        <section class="page-body-area">
            <form action="{{ route('admin.profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 lg:col-span-8">
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] overflow-hidden">
                            <div
                                class="flex items-center justify-between p-4 lg:p-6 border-b border-[#E2E6EA] gap-3 flex-wrap">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-11 h-11 rounded-full bg-[#EFF6FF] flex items-center justify-center flex-[0_0_auto]">
                                        <i class="fa-solid fa-lock text-[#2563EB]"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg lg:text-xl font-bold text-[#0D1828] mb-1">
                                            {{ __('Password Settings') }}
                                        </h3>
                                        <p class="text-[15px] font-normal text-[#8D9BAD]">
                                            {{ __('Use at least 6 characters and confirm the new password carefully.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 lg:p-6">
                                <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">
                                    <x-form.input label="{{ __('Current Password') }}" name="current_password" type="password"
                                        placeholder="{{ __('Enter current password') }}" :req="true" col="col-span-12" />

                                    <x-form.input label="{{ __('New Password') }}" name="password" type="password"
                                        placeholder="{{ __('Enter new password') }}" :req="true" col="col-span-12 md:col-span-6" />

                                    <x-form.input label="{{ __('Confirm New Password') }}" name="password_confirmation"
                                        type="password" placeholder="{{ __('Confirm new password') }}" :req="true"
                                        col="col-span-12 md:col-span-6" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-4">
                        <div class="bg-[#F1F3F5] rounded-[16px] p-6 h-full flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-[#0D1828] mb-3">{{ __('Password Tips') }}</h3>
                                <p class="text-[14px] text-[#8D9BAD] leading-6">
                                    {{ __('Choose a password that is easy for you to remember but difficult for others to guess.') }}
                                </p>
                                <p class="text-[14px] text-[#8D9BAD] leading-6">{{ __('Use at least 6 characters.') }}</p>
                                <p class="text-[14px] text-[#8D9BAD] leading-6">{{ __('Use a combination of uppercase and lowercase letters, numbers, and symbols to make it strong.') }}</p>
                            </div>
                            <button type="submit"
                                class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold h-11 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 text-sm">
                                <i class="fa-solid fa-key"></i>
                                {{ __('Update Password') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
