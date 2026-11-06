<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="material_code" label="{{ __('Material Code') }}" :value="$material->material_code" req="true" />
            <x-form.input name="material_name" label="{{ __('Material Name') }}" :value="$material->material_name" req="true" />
            <x-form.select2 name="category_id" label="{{ __('Category') }}" :options="$categories" :selected="$material->category_id" />
            <x-form.select2 name="unit_id" label="{{ __('Unit') }}" :options="$units" :selected="$material->unit_id" req="true" />
            <x-form.input name="default_reorder_level" label="{{ __('Default Reorder Level') }}" :value="$material->default_reorder_level" req="true" />
            <x-form.input name="maximum_stock_level" label="{{ __('Maximum Stock Level') }}" :value="$material->maximum_stock_level" />
            <x-form.input name="purchase_cost" label="{{ __('Purchase Cost') }}" :value="$material->purchase_cost" req="true" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$material->status?->value ?? $material->status" req="true" />
            <x-form.textarea name="description" label="{{ __('Description') }}" :value="$material->description" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.inventory.materials.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
