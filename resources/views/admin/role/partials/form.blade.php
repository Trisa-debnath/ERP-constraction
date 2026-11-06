@php
    $selectedPermissionIds = $selectedPermissionIds ?? [];
    $isSystemLocked = $isSystemLocked ?? false;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[13px] lg:text-base font-medium text-[#8D9BAD] uppercase mb-2">
                    {{ __('Role Name') }}
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}"
                    {{ $isSystemLocked ? 'readonly' : '' }}
                    class="w-full h-12 px-4 rounded-xl border {{ $errors->has('name') ? 'border-red-500' : 'border-[#E2E6EA]' }} bg-[#F1F3F5] focus:outline-none focus:border-blue-500" />
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                @if ($isSystemLocked)
                    <p class="text-xs text-[#8D9BAD] mt-2">{{ __('System role name cannot be edited by your account') }}</p>
                @endif
            </div>

            <div class="flex items-end justify-start md:justify-end">
                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full {{ ($role->is_system ?? false) ? 'bg-[#DBEAFE] text-[#1D4ED8]' : 'bg-[#ECFDF3] text-[#027A48]' }}">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span class="text-xs font-semibold">{{ ($role->is_system ?? false) ? __('System Role') : __('Custom Role') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between flex-wrap gap-3 mb-5">
            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Permissions by Module') }}</h3>
            <button type="button" id="toggleAllPermissions"
                class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs inline-flex items-center gap-1.5 transition-all">
                {{ __('Toggle All') }}
            </button>
        </div>

        @if ($isSystemLocked)
            <p class="text-sm text-[#8D9BAD] mb-4">{{ __('System role permissions are locked for your account.') }}</p>
        @endif

        <div class="space-y-6">
            @foreach ($permissionsGrouped as $groupTitle => $permissions)
                <div class="border border-[#E2E6EA] rounded-xl p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-base font-semibold text-[#0F1B2D]">{{ __($groupTitle) }}</h4>
                        <label class="inline-flex items-center gap-2 text-sm text-[#8D9BAD] cursor-pointer">
                            <input type="checkbox" class="js-group-toggle" data-group="group-{{ $loop->index }}"
                                {{ $isSystemLocked ? 'disabled' : '' }}>
                            {{ __('Select all') }}
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($permissions as $permission)
                            @php
                                $pid = is_array($permission) ? ($permission['id'] ?? null) : ($permission->id ?? null);
                                $pname = is_array($permission) ? ($permission['name'] ?? '') : ($permission->name ?? '');
                            @endphp

                            @if ($pid)
                                <label class="flex items-center gap-2 text-sm text-[#4A5568]">
                                    <input type="checkbox" name="permissions[]" value="{{ $pid }}"
                                        class="js-permission-checkbox group-{{ $loop->parent->index }} accent-blue-600"
                                        {{ in_array($pid, old('permissions', $selectedPermissionIds), true) ? 'checked' : '' }}
                                        {{ $isSystemLocked ? 'disabled' : '' }}>
                                    {{ ucwords(__($pname)) }}
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @error('permissions')
            <p class="text-red-500 text-xs mt-3">{{ $message }}</p>
        @enderror
        @error('permissions.*')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.roles.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>

        <button type="submit" {{ $isSystemLocked ? 'disabled' : '' }}
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm {{ $isSystemLocked ? 'opacity-50 cursor-not-allowed' : '' }}">
            {{ $submitText }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleAllBtn = document.getElementById('toggleAllPermissions');
            if (toggleAllBtn) {
                toggleAllBtn.addEventListener('click', function() {
                    const checkboxes = Array.from(document.querySelectorAll('.js-permission-checkbox:not(:disabled)'));
                    const shouldCheck = checkboxes.some(cb => !cb.checked);
                    checkboxes.forEach(cb => cb.checked = shouldCheck);
                });
            }

            document.querySelectorAll('.js-group-toggle').forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const groupClass = this.dataset.group;
                    document.querySelectorAll(`.${groupClass}:not(:disabled)`).forEach(cb => {
                        cb.checked = this.checked;
                    });
                });
            });
        });
    </script>
@endpush
