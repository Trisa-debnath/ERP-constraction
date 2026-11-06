@props([
    'category' => null,
    'action',
    'method' => 'POST',
    'submitLabel',
    'statuses' => [],
])

@php
    $currentStatus = old('status', $category?->status?->value ?? \App\Enums\RecordStatus::Active->value);
@endphp

<div class="overflow-hidden rounded-[28px] border border-[#E2E6EA] bg-white shadow-[0_20px_60px_rgba(15,23,42,0.05)]">
    <div class="border-b border-[#EEF2F6] px-6 py-5">
        <h2 class="text-lg font-bold text-[#0F1B2D]">{{ $category ? __('Edit Category') : __('Create Category') }}</h2>
        <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Keep document categories simple, searchable, and consistent across the repository.') }}</p>
    </div>

    <form action="{{ $action }}" method="POST" class="p-6 space-y-5">
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="grid grid-cols-12 gap-4">
            <x-form.input name="name" :label="__('Category Name')" :value="old('name', $category?->name)" req="true" :placeholder="__('e.g. Site Reports')" col="col-span-12 md:col-span-6" />
            <x-form.input name="code" :label="__('Category Code')" :value="old('code', $category?->code)" req="true" :placeholder="__('e.g. site-reports')" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="status" :label="__('Status')" :options="$statuses" :selected="$currentStatus" req="true" col="col-span-12 md:col-span-6" />
            <x-form.textarea name="description" :label="__('Description')" :value="old('description', $category?->description)" :placeholder="__('Short guidance for how this category should be used.') " col="col-span-12" :rows="4" />
        </div>

        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('admin.documents.categories.index') }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-3 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
                {{ __('Back') }}
            </a>
            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs">
                {{ $submitLabel }}
            </button>
        </div>
    </form>
</div>
