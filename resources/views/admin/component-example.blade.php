@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')

    <!-- main page -->
    <div class="page__body  p-4 lg:p-6">

        <!-- page header -->
        <div class="header flex items-center justify-between mb-6 lg:mb-10 flex-wrap gap-4 text-center md:text-start">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Component Example') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Here You Can See All type of Components used In this projects') }}</p>
            </div>
        </div>

        <!-- page body -->
        <section class="page-body-area">
            {{-- General Information --}}
            <div class="general-information bg-white rounded-2xl border border-[#E2E6EA]">
                <div
                    class="header flex items-center justify-center md:justify-between p-4 lg:p-6 border-b border-[#E2E6EA] gap-3 flex-wrap">
                    <div class="left flex flex-wrap justify-center items-center gap-4 w-full md:w-max">
                        <div
                            class="icon w-11 h-11 rounded-full bg-[#FFFBEB] flex items-center justify-center flex-[0_0_auto]">
                            <img src="{{ asset('admin/assets/img/icons/briefcase.png') }}" alt="">
                        </div>
                        <div class="text text-center md:text-start  w-full md:w-max">
                            <h3 class="text-lg lg:text-xl font-bold text-[#0D1828] mb-1">{{ __('Components') }}</h3>
                            <p class="text-[15px] font-normal text-[#8D9BAD]">
                                {{ __('Here You Can See All type of Components used In this projects') }}
                            </p>
                        </div>
                    </div>

                    <div class="right md:ml-auto">
                        <span
                            class="text-base font-medium text-[#8D9BAD] bg-[#E2E6EA] h-12 flex items-center justify-center rounded-[100px] px-4 whitespace-nowrap">
                            {{ __('Page 1') }}
                        </span>
                    </div>
                </div>

                <form action="#" class="p-4 lg:p-6 bg-white rounded-2xl">
                    <div class="grid grid-cols-12 gap-y-6 gap-x-4 lg:gap-x-6">

                        {{-- Input Example --}}
                        <x-form.input label="{{ __('Email') }}" name="email" type="email"
                            placeholder="{{ __('Email') }}" req="true" />

                        {{-- Phone Example --}}
                        @php
                            // Initialize $user as a generic object with your mock data
                            $user = (object) [
                                'phone' => '1712345678',
                                'country_code' => '+880',
                            ];
                        @endphp

                        <x-form.phone label="{{ __('Phone Number') }}" name="phone" codeName="country_code" :value="$user->phone"
                            :codeValue="$user->country_code" :req="true" />

                        {{-- 1. Standard Date Picker (Default) --}}
                        <x-form.date-picker name="dob" label="{{ __('Date of Birth') }}" :req="true" />

                        {{-- 2. Date + Time Picker --}}
                        <x-form.date-picker name="event_start" label="{{ __('Event Start') }}" :enableTime="true"
                            dateFormat="Y-m-d h:i K" placeholder="{{ __('Select date & time') }}" />
                        {{-- Time Only Picker --}}
                        <x-form.date-picker name="opening_time" label="{{ __('Opening Time') }}" :enableTime="true" :noCalendar="true"
                            dateFormat="h:i K" placeholder="{{ __('Select time') }}" />

                        @php
                            $user = App\Models\User::first();
                        @endphp

                        <label
                            class="block text-[14px] md:text-xl font-semibold text-[#4A5568] uppercase tracking-[-0.02em] -mb-2.5! lg:mb-1 col-span-12">
                            {{ __('Brand visuals') }}
                        </label>

                        {{-- 1. Yellow Active State (Restaurant LOGO) --}}
                        <x-form.image-upload name="restaurant_logo" title="{{ __('Restaurant LOGO') }}"
                            subtitle="{{ __('JPG, PNG, GIF or WEBP. Max 2MB.') }}" :current-image="$user->profilePhoto ? $user->profilePhoto : null" :active="true" />

                        {{-- 2. Gray Inactive State (Cover Photo) --}}
                        <x-form.image-upload name="cover_photo" title="{{ __('Cover Photo') }}" subtitle="{{ __('PNG, JPG · 5MB max') }}" />

                        {{-- 3. Gray Inactive State (Manager Photo) --}}
                        <x-form.image-upload name="manager_photo" title="{{ __('Manager Photo') }}" subtitle="{{ __('PNG, JPG · 2MB max') }}" />
                        <div class="col-span-12">
                            <h3 class="text-base font-bold text-[#4A5568] uppercase tracking-tight -mb-2.5">{{ __('Payout Details') }}</h3>
                        </div>

                        @php
                            $expenseCategories = [
                                ['id' => 1, 'text' => 'Food'],
                                ['id' => 2, 'text' => 'Beverages'],
                                ['id' => 3, 'text' => 'Supplies'],
                            ];
                        @endphp
                        {{-- Select Example --}}
                        <x-form.select2 name="expense_category_id" :options="$expenseCategories" placeholder="{{ __('Select category') }}"
                            inputId="expense_category_id_select2" col="col-span-12" />

                        <x-form.select2 label="{{ __('Categories') }}" name="categories[]" multiple :options="[1 => 'Food', 2 => 'Drinks', 3 => 'Desserts']" />

                        {{-- Switch Example --}}
                        <x-form.switch name="status" title="{{ __('Restaurant Status') }}" value="active" :req="true"
                            col="col-span-2" />
                        <x-form.switch name="status" value="active" :req="true" col="col-span-2" />
                        <x-form.switch name="status" :req="true" col="col-span-2" />

                        @php
                            $paymentMethods = [
                                'wave' => 'Wave',
                                'bank' => 'Bank Transfer',
                                'cash' => 'Cash on Delivery', // You can easily add more!
                            ];
                        @endphp
                        {{-- Radio Example --}}
                        <x-form.radio label="{{ __('Payment Method') }}" name="payment_method" :options="$paymentMethods" selected="wave"
                            :req="true" col="col-span-12 md:col-span-6" gridCols="grid-cols-2 lg:grid-cols-3" />

                        {{-- Text area Example --}}
                        <div class="md:col-span-12">
                            <x-form.textarea name="description" :label="__('Description')"
                                placeholder="{{ __('Enter department description') }}" quill="true" />
                        </div>

                        {{-- Checkbox Pills Example default --}}
                        <x-form.checkbox-pills label="{{ __('Opening Days') }}" name="days[]" :selected="['mon', 'wed', 'fri']" :req="true" />
                        {{--  custom checkbox pills --}}
                        <x-form.checkbox-pills label="{{ __('Available Sizes') }}" name="sizes[]" :options="['s' => 'S', 'm' => 'M', 'l' => 'L', 'xl' => 'XL']"
                            :selected="['m', 'l']" />
                    </div>
                </form>

            </div>

        </section>
    </div>
@endsection
