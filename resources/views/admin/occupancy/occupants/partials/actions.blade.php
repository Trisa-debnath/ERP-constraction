<div class="flex items-center gap-3">
    @can('admin.occupancy.occupants.show')
        <a href="{{ route('admin.occupancy.occupants.show', $occupant) }}" class="text-[#0F172A] hover:text-[#FF6A00]">{{ __('View') }}</a>
    @endcan
    @can('admin.occupancy.occupants.update')
        <a href="{{ route('admin.occupancy.occupants.edit', $occupant) }}" class="text-[#0F172A] hover:text-[#FF6A00]">{{ __('Edit') }}</a>
    @endcan
    @can('admin.occupancy.allocations.store')
        <a href="{{ route('admin.occupancy.allocations.create', ['occupant_id' => $occupant->id]) }}" class="text-[#0F172A] hover:text-[#FF6A00]">{{ __('Allocate') }}</a>
    @endcan
    @can('admin.occupancy.occupants.transfers.store')
        <a href="{{ route('admin.occupancy.occupants.transfers.create', $occupant) }}" class="text-[#0F172A] hover:text-[#FF6A00]">{{ __('Transfer') }}</a>
    @endcan
</div>
