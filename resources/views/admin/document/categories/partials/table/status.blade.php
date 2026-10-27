<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ ($category->status?->value ?? $category->status) === 'active' ? 'border-[#DCFCE7] bg-[#F0FDF4] text-[#15803D]' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#64748B]' }}">
    {{ str($category->status?->value ?? $category->status)->replace('_', ' ')->title() }}
</span>
