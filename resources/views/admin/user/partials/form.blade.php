@php
    $selectedRoles = old('roles', isset($user) ? $user->roles->pluck('name')->all() : []);
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="name" label="{{ __('Full Name') }}" :value="$user->name ?? null" req="true"
                placeholder="{{ __('Enter full name') }}" col="col-span-12 md:col-span-6" />
            <x-form.input name="email" type="email" label="{{ __('Email') }}" :value="$user->email ?? null" req="true"
                placeholder="{{ __('Enter email address') }}" col="col-span-12 md:col-span-6" />
            <x-form.input name="phone" label="{{ __('Phone') }}" :value="$user->phone ?? null"
                placeholder="{{ __('Enter phone number') }}" col="col-span-12 md:col-span-6" />
            <x-form.input name="password" type="password" label="{{ __('Password') }}"
                placeholder="{{ isset($user) ? __('Leave blank to keep current password') : __('Set a password') }}"
                :req="! isset($user)" col="col-span-12 md:col-span-6" toggle-password="true" />
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Role Assignment') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Assign one or more system roles to this user.') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <x-form.switch
                name="is_active"
                :title="__('User Status')"
                :value="old('is_active', ($user->is_active ?? true) ? '1' : '0')"
                on-label="1"
                off-label="0"
                col="col-span-12 md:col-span-4" />

            <div class="col-span-12 md:col-span-8">
                <x-form.checkbox-pills
                    name="roles[]"
                    :label="__('Roles')"
                    :options="$roles->pluck('name', 'name')->all()"
                    :selected="$selectedRoles"
                    req="true" />
            </div>
        </div>

        <x-input-error :messages="$errors->get('roles.*')" class="mt-1" />
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.users.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
