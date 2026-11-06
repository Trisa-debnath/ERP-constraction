@extends('admin.layouts.master')

@section('title', __('Edit Profile'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Edit Profile') }}" />
@endpush

@section('content')
    <div class="page__body p-4 lg:p-6">
        <div class="header flex items-center justify-between mb-6 lg:mb-10 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Profile') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ __('Keep your account information up to date from one place.') }}
                </p>
            </div>
        </div>

        <section class="page-body-area">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 lg:col-span-8 space-y-6">
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] overflow-hidden">
                            <div
                                class="flex items-center justify-between p-4 lg:p-6 border-b border-[#E2E6EA] gap-3 flex-wrap">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-11 h-11 rounded-full bg-[#FFFBEB] flex items-center justify-center flex-[0_0_auto]">
                                        <i class="fa-solid fa-user text-[#F59E0B]"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg lg:text-xl font-bold text-[#0D1828] mb-1">
                                            {{ __('Personal Information') }}
                                        </h3>
                                        <p class="text-[15px] font-normal text-[#8D9BAD]">
                                            {{ __('Update your basic account details and contact information.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 lg:p-6">
                                <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">
                                    <x-form.input label="{{ __('Full Name') }}" name="name" :value="old('name', $user->name)"
                                        placeholder="{{ __('Enter your full name') }}" :req="true" col="col-span-12 md:col-span-6" />

                                    <x-form.input label="{{ __('Email Address') }}" name="email" type="email"
                                        :value="old('email', $user->email)" placeholder="email@example.com"
                                        col="col-span-12 md:col-span-6" />

                                    <x-form.phone label="{{ __('Phone Number') }}" name="phone" :value="old('phone', $user->phone)"
                                        codeName="phone_code" :codeValue="old('phone_code', $user->phone_code)" :req="true"
                                        col="col-span-12 md:col-span-6" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-4 space-y-6">
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6">{{ __('Profile Photo') }}</h3>

                            <x-form.image-upload name="profile_photo" title="{{ __('Upload Profile Photo') }}"
                                subtitle="{{ __('PNG, JPG or JPEG. Max 2MB.') }}" :current-image="old('profile_photo_preview_url', $user->profile_photo)"
                                col="col-span-12" />
                        </div>

                        <div class="bg-[#F1F3F5] rounded-[16px] p-6 text-center">
                            <p class="text-[14px] text-[#8D9BAD] mb-6">
                                {{ __('Review the details carefully before saving your changes.') }}
                            </p>

                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold h-11 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 text-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                                {{ __('Update Profile') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
