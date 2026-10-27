@extends('admin.layouts.master')

@section('title', __('Forgot Password'))

@section('hide_header', true)
@section('hide_sidebar', true)
@section('hide_footer', true)

@section('content')
    <section class="login-area flex items-center justify-center m-auto h-screen px-4">
        <div class="login-content flex flex-col gap-6 bg-white p-6 lg:p-10 border border-[#E2E6EA] rounded-[16px] lg:min-w-[520px]">
            <div>
                <h1 class="text-[22px] font-bold text-[#0D1828]">{{ __('Forgot Password') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Enter your account email and we will send a reset link.') }}</p>
            </div>

            <form action="{{ route('admin.auth.forget.password.submit') }}" method="POST">
                @csrf
                <x-form.input label="{{ __('Email') }}" name="email" type="email" :value="old('email')" req="true"
                    placeholder="{{ __('Enter your email') }}" col="col-span-12" />

                <button
                    class="bg-[#FF6A00] hover:bg-transparent hover:text-[#FF6A00] text-white font-medium h-12 px-7 rounded-full border border-[#FF6A00] transition-all duration-300 ease-in-out w-full flex items-center justify-center gap-2">
                    {{ __('Send Reset Link') }}
                </button>
            </form>
        </div>
    </section>
@endsection
