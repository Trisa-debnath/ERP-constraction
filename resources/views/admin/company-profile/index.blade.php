@extends('admin.layouts.master')

@section('title', __('Company Profile'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('System'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Company Profile') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Company Profile') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Maintain the single company identity record used across the ERP.') }}</p>
            </div>
        </div>

        @can('admin.company-profile.update')
        <form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-6">
            @csrf

            <div class="col-span-12 lg:col-span-8 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <x-form.input name="company_name" label="{{ __('Company Name') }}" :value="$companyProfile->company_name"
                        req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="registration_number" label="{{ __('Registration Number') }}" :value="$companyProfile->registration_number"
                        col="col-span-12 md:col-span-6" />
                    <x-form.input name="tax_number" label="{{ __('Tax Number') }}" :value="$companyProfile->tax_number"
                        col="col-span-12 md:col-span-6" />
                    <x-form.phone label="{{ __('Phone') }}" name="phone" codeName="phone_code" :value="$companyProfile->phone"
                        :codeValue="$companyProfile->phone_code" col="col-span-12 md:col-span-6" />
                    <x-form.input name="email" type="email" label="{{ __('Email') }}" :value="$companyProfile->email"
                        col="col-span-12 md:col-span-6" />
                    <x-form.input name="timezone" label="{{ __('Timezone') }}" :value="$companyProfile->timezone"
                        req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="currency_code" label="{{ __('Currency Code') }}" :value="$companyProfile->currency_code"
                        req="true" col="col-span-12 md:col-span-6" />
                    <x-form.textarea name="address" label="{{ __('Address') }}" :value="$companyProfile->address" rows="4" col="col-span-12" />
                </div>
            </div>

            <div class="col-span-12 lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('Logo') }}</h3>

                    <x-form.image-upload
                        name="logo"
                        :title="__('Upload Logo')"
                        :subtitle="__('PNG, JPG, WEBP · 2MB max')"
                        :current-image="$companyProfile->logoUrl()"
                        col="col-span-12"
                        accept=".jpg,.jpeg,.png,.webp" />
                </div>

                <div class="bg-[#F1F3F5] rounded-2xl p-6">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold h-11 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 text-sm">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ __('Save Company Profile') }}
                    </button>
                </div>
            </div>
        </form>
        @endcan
    </div>
@endsection
