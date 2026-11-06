@extends('admin.layouts.master')

@section('title', 'Add Language')

@section('content')
    <!-- main page -->
    <div class="page__body p-6">

        <!-- page header -->
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Add Language') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Create a new language for your application') }}
                </p>
            </div>

            <a href="{{ route('admin.language.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium h-11 px-6 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                {{ __('Back to List') }}
            </a>
        </div>

        <!-- page body -->
        <div class="max-w-full">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 lg:p-8">
                @can('admin.language.store')
                <form action="{{ route('admin.language.store') }}" method="POST">
                    @csrf

                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-base font-medium text-[#0f172a] mb-2">
                            {{ __('Title') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            placeholder="{{ __('e.g., English') }}"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#0f172a] font-normal text-base outline-none focus:border-blue-500 focus:bg-white transition-all"
                            required>
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-base font-medium text-[#0f172a] mb-2">
                            {{ __('Name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="{{ __('e.g., en') }}"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#0f172a] font-normal text-base outline-none focus:border-blue-500 focus:bg-white transition-all"
                            required>
                        <p class="text-[#8D9BAD] text-sm mt-2">{{ __('Use ISO 639-1 language code (e.g., en, ar, fr)') }}
                        </p>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Direction -->
                    <div class="mb-8">
                        <label for="direction" class="block text-base font-medium text-[#0f172a] mb-2">
                            {{ __('Direction') }}
                        </label>
                        <select name="direction" id="direction"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#0f172a] font-normal text-base outline-none focus:border-blue-500 focus:bg-white transition-all">
                            <option value="ltr" {{ old('direction') == 'ltr' ? 'selected' : '' }}>
                                {{ __('Left to Right (LTR)') }}
                            </option>
                            <option value="rtl" {{ old('direction') == 'rtl' ? 'selected' : '' }}>
                                {{ __('Right to Left (RTL)') }}
                            </option>
                        </select>
                        <p class="text-[#8D9BAD] text-sm mt-2">{{ __('Select text direction for this language') }}</p>
                        <x-input-error :messages="$errors->get('direction')" class="mt-2" />
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('admin.language.index') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium h-11 px-6 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium h-11 px-6 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-plus"></i>
                            {{ __('Create Language') }}
                        </button>
                    </div>
                </form>
                @endcan
            </div>
        </div>
    </div>
@endsection
