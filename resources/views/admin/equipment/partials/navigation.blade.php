@php
    $recordView = $recordView ?? request('record_view', 'all');
    $navigationItems = [
        [
            'title' => __('Equipment Register'),
            'description' => __('Master equipment cards, ownership, status, and documents.'),
            'url' => route('admin.equipment.assets.index'),
            'active' => request()->routeIs('admin.equipment.assets.index')
                || request()->routeIs('admin.equipment.assets.create')
                || request()->routeIs('admin.equipment.assets.show')
                || request()->routeIs('admin.equipment.assets.edit'),
        ],
        [
            'title' => __('Site Assignments'),
            'description' => __('Current site allocation and assignment history by asset.'),
            'url' => route('admin.equipment.assignments.index'),
            'active' => request()->routeIs('admin.equipment.assignments.*')
                || request()->routeIs('admin.equipment.assets.assignments.*'),
        ],
        [
            'title' => __('Arrival Records'),
            'description' => __('Received equipment, arrival snapshots, and discrepancy notes.'),
            'url' => route('admin.equipment.movements.index', ['record_view' => 'arrival']),
            'active' => request()->routeIs('admin.equipment.movements.*') && $recordView === 'arrival',
        ],
        [
            'title' => __('Dispatch Records'),
            'description' => __('Outbound dispatches, approvals, and transit status.'),
            'url' => route('admin.equipment.movements.index', ['record_view' => 'dispatch']),
            'active' => request()->routeIs('admin.equipment.movements.*') && $recordView === 'dispatch',
        ],
        [
            'title' => __('Movements'),
            'description' => __('Complete movement register across dispatch and arrival stages.'),
            'url' => route('admin.equipment.movements.index'),
            'active' => request()->routeIs('admin.equipment.movements.*') && $recordView === 'all',
        ],
        [
            'title' => __('Meter Readings'),
            'description' => __('Mileage and hour meter reading history across accessible equipment.'),
            'url' => route('admin.equipment.meter-readings.index'),
            'active' => request()->routeIs('admin.equipment.meter-readings.*'),
        ],
        [
            'title' => __('Equipment Status History'),
            'description' => __('Operational status and condition change history across accessible equipment.'),
            'url' => route('admin.equipment.status-history.index'),
            'active' => request()->routeIs('admin.equipment.status-history.*'),
        ],
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach ($navigationItems as $item)
        <a href="{{ $item['url'] }}"
            class="rounded-2xl border p-5 transition {{ $item['active'] ? 'border-[#FF6A00] bg-[#FFF7ED] shadow-sm' : 'border-[#E2E6EA] bg-white hover:border-[#FDBA74]' }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-[#0F172A]">{{ $item['title'] }}</h2>
                    <p class="text-sm text-[#8D9BAD] mt-2">{{ $item['description'] }}</p>
                </div>
                @if ($item['active'])
                    <span class="inline-flex rounded-full bg-[#FF6A00] px-3 py-1 text-xs font-semibold text-white">{{ __('Open') }}</span>
                @endif
            </div>
        </a>
    @endforeach
</div>
