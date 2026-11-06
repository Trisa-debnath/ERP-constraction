@extends('admin.layouts.master')

@section('title', __('General Settings'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Settings'), 'url' => '#']]" current="{{ __('General Settings') }}" />
@endpush

@section('content')
    @php
        $mediaCards = [
            ['name' => 'logo_id', 'label' => __('Website Logo'), 'preview' => $generalSetting->logo, 'subtitle' => __('Primary website brand image')],
            ['name' => 'favicon_id', 'label' => __('Favicon'), 'preview' => $generalSetting->favicon, 'subtitle' => __('Browser tab icon')],
            // ['name' => 'footer_logo_id', 'label' => __('Footer Logo'), 'preview' => $generalSetting->footer_logo, 'subtitle' => __('Footer and secondary branding image')],
        ];
    @endphp

    <div class="page__body p-4 lg:p-6">
        <div class="header flex items-center justify-between mb-6 lg:mb-10 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('General Settings') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ __('Manage company identity, contact details, localization, and brand assets from one shared settings screen.') }}
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-[12px] px-4 py-3 text-sm font-medium">
                <i class="fa-solid fa-circle-check text-green-500"></i>
                {{ session('success') }}
            </div>
        @endif

        <section class="page-body-area">

            <form action="{{ route('admin.general-setting.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 lg:col-span-8 space-y-6">
                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-blue-600 rounded-full"></span>
                                {{ __('Company Identity') }}
                            </h3>

                            <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">
                                <x-form.input label="{{ __('Company Name') }}" name="company_name" :value="$companyProfile->company_name"
                                    placeholder="{{ __('Enter company name') }}" req="true" col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Website Name') }}" name="website_name" :value="$generalSetting->website_name"
                                    placeholder="{{ __('Enter website name') }}" col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Registration Number') }}" name="registration_number" :value="$companyProfile->registration_number"
                                    placeholder="{{ __('Enter registration number') }}" col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Tax Number') }}" name="tax_number" :value="$companyProfile->tax_number"
                                    placeholder="{{ __('Enter tax number') }}" col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Email Address') }}" name="email" type="email" :value="$companyProfile->email"
                                    placeholder="hello@yoola.com" col="col-span-12 md:col-span-6" />
                                <x-form.phone label="{{ __('Phone Number') }}" name="phone" codeName="phone_code"
                                    :value="$companyProfile->phone" :codeValue="$companyProfile->phone_code"
                                    col="col-span-12 md:col-span-6" />
                                <x-form.phone label="{{ __('WhatsApp Number') }}" name="whatsapp" codeName="whatsapp_code"
                                    :value="$generalSetting->whatsapp" :codeValue="$generalSetting->whatsapp_code"
                                    col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Timezone') }}" name="timezone" :value="$companyProfile->timezone"
                                    req="true" col="col-span-12 md:col-span-6" />
                                <x-form.input label="{{ __('Currency Code') }}" name="currency_code" :value="$companyProfile->currency_code"
                                    req="true" col="col-span-12 md:col-span-6" />
                                <x-form.textarea label="{{ __('Address') }}" name="address" :value="$companyProfile->address ?: $generalSetting->address"
                                    placeholder="{{ __('Enter business address') }}" rows="4" col="col-span-12" />
                            </div>
                        </div>

                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-blue-600 rounded-full"></span>
                                {{ __('Brand Assets') }}
                            </h3>

                            <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">
                                @foreach ($mediaCards as $mediaCard)
                                    <div class="col-span-12 md:col-span-6">
                                        <x-form.image-upload :name="$mediaCard['name']" :title="$mediaCard['label']"
                                            :subtitle="$mediaCard['subtitle']" :current-image="$mediaCard['preview']"
                                            col="col-span-12" />
                                        <label class="mt-3 inline-flex items-center gap-2 text-sm text-[#8D9BAD]">
                                            <span>{{ $mediaCard['label']}}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-4 space-y-6">
                        {{-- <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6">{{ __('Company Logo') }}</h3>
                            <x-form.image-upload
                                name="company_logo"
                                :title="__('Upload Company Logo')"
                                :subtitle="__('PNG, JPG, WEBP · 2MB max')"
                                :current-image="$companyProfile->logoUrl()"
                                col="col-span-12"
                                accept=".jpg,.jpeg,.png,.webp" />
                        </div> --}}

                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <h3 class="text-lg font-bold text-[#0D1828] mb-6">{{ __('Settings Summary') }}</h3>

                            <div class="space-y-0">
                                <div class="flex items-center justify-between py-3 border-b border-[#F1F3F5]">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Mode') }}</span>
                                    @if ($generalSetting->has_configured_data)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            <i class="fa-solid fa-pen-to-square"></i> {{ __('Configured') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            <i class="fa-solid fa-circle-plus"></i> {{ __('Ready To Add') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-[#F1F3F5]">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Record Key') }}</span>
                                    <span class="text-[14px] font-semibold text-[#0F1B2D]">{{ $generalSetting->key }}</span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-[#F1F3F5] gap-4">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Company Name') }}</span>
                                    <span class="text-[14px] font-semibold text-[#0F1B2D] text-right max-w-[180px] truncate">
                                        {{ $companyProfile->company_name ?: '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-[#F1F3F5] gap-4">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Email') }}</span>
                                    <span class="text-[14px] font-semibold text-[#0F1B2D] text-right max-w-[180px] truncate">
                                        {{ $companyProfile->email ?: '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between py-3 border-b border-[#F1F3F5] gap-4">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Website Name') }}</span>
                                    <span class="text-[14px] font-semibold text-[#0F1B2D] text-right max-w-[180px] truncate">
                                        {{ $generalSetting->website_name ?: '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between py-3 gap-4">
                                    <span class="text-[14px] font-medium text-[#8D9BAD]">{{ __('Last Updated') }}</span>
                                    <span class="text-[14px] font-semibold text-[#0F1B2D]">
                                        {{ $generalSetting->updated_at?->diffForHumans() ?: '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[16px] border border-[#E2E6EA] p-4 lg:p-6">
                            <div class="mb-4 pb-4 border-b border-[#E2E6EA]">
                                <h5 class="text-lg font-bold text-[#0F1B2D] tracking-[-0.01em]">{{ __('How this works') }}</h5>
                                <p class="text-[15px] font-normal text-[#8D9BAD]">{{ __('One combined singleton settings flow') }}</p>
                            </div>

                            <div class="space-y-3 text-[14px] text-[#8D9BAD]">
                                <p>{{ __('1. This screen updates both the website general settings and the ERP company profile together.') }}</p>
                                <p>{{ __('2. Shared company contact information is kept in sync across both records.') }}</p>
                                <p>{{ __('3. The company name and timezone also update the app environment values used by the system.') }}</p>
                            </div>
                        </div>

                        <div class="bg-[#F1F3F5] rounded-[16px] p-6 text-center">
                            <p class="text-[14px] text-[#8D9BAD] mb-6">
                                {{ __('Update the common company identity, branding, contact, and app image settings from one place.') }}
                            </p>
                             @can('admin.general-setting.update')
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold h-11 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 text-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                                {{ $generalSetting->has_configured_data || filled($companyProfile->company_name) ? __('Update Settings') : __('Save Settings') }}
                            </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </form>

        </section>
    </div>
@endsection
