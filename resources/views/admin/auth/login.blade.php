@extends('admin.layouts.master')

@section('title', 'Login')

@section('hide_header', true)
@section('hide_sidebar', true)
@section('hide_footer', true)

@section('content')
    <section class="login-area flex items-center justify-center m-auto h-screen px-4">
        <div
            class="login-content flex flex-col items-center justify-center gap-4 lg:gap-[30px] bg-white p-4 lg:px-[30px] lg:py-10  border border-[#E2E6EA] rounded-[16px]  lg:min-w-[533px]">
            <div class="logo">
                <img class="w-[180px] h-[180px] object-cover"
                    src="{{ $companyProfile?->logoUrl() ?? asset('admin/assets/img/fav-icon/cons.png') }}" alt="">
            </div>

            <div class="title flex flex-col items-center gap-[2px]">
                <h5 class="font-bold text-[22px] tracking-[-0.01em] text-[#0D1828]">{{ __('Welcome back') }}</h5>
                <p class="font-normal text-base  tracking-[-0.01em] text-[#8D9BAD]">{{ __('Sign in to :company Back Office', ['company' => $companyProfile?->company_name ?? 'CapitalIcon']) }}
                </p>
            </div>
            <div class="form w-full">
                <form action="{{ route('admin.auth.login.submit') }}" method="POST">
                    @csrf
                    <!-- Hidden FCM fields - will be populated by Firebase -->
                <input type="hidden" name="fcm_token" id="fcm_token">
                <input type="hidden" name="device_type" id="device_type" value="web">
                <input type="hidden" name="device_name" id="device_name">

                    <x-form.input label="{{ __('Email') }}" name="email" type="email" placeholder="{{ __('Email') }}" value="{{ old('email', env('SUPER_ADMIN_EMAIL')) }}"
                        icon="admin/assets/img/icons/envelope-01.png" req="true" />

                    <div class="mb-[30px]">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
                                {{ __('Password') }} <span class="text-red-500">*</span>
                            </label>
                            <a href="{{ route('admin.auth.forget.password.request') }}"
                                class="text-base font-normal text-[#FF6A00] transition duration-200 hover:underline">
                                {{ __('Forgot password?') }}
                            </a>
                        </div>

                        <x-form.input
                            name="password"
                            type="password"
                            :value="old('password', env('SUPER_ADMIN_PASSWORD'))"
                            :placeholder="__('Enter your password')"
                            icon="admin/assets/img/icons/lock-01.png"
                            req="true"
                            col="col-span-12"
                            toggle-password="true" />
                    </div>

                    <div class="login-btn">
                        <button
                            class="bg-[#FF6A00] hover:bg-transparent hover:text-[#FF6A00] text-white font-medium h-10 lg:h-12 px-7 rounded-full border border-[#FF6A00] transition-all duration-300 ease-in-out w-full flex items-center gap-2 items-center justify-center">
                            {{ __('Log In') }}
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                    <p class="text-[#8D9BAD] text-base font-normal text-center flex items-center justify-center mt-4">
                        {{ __('Protected admin area · Contact Super Admin for access') }}
                    </p>
                </form>
            </div>
        </div>
    </section>
@endsection
