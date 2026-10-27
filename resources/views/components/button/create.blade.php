@props([
    'url' => '#',
    'modal' => 'crud_create',
    'text' => 'Create',
])

<a href="{{ $url }}" @if ($modal) onclick="toggleModal('{{ $modal }}')" @endif
    {{ $attributes->merge(['class' => 'bg-[#FF6A00] hover:bg-transparent hover:text-[#FF6A00] text-white font-medium h-10 lg:h-12 px-7 rounded-full border border-[#FF6A00] transition-all duration-300 ease-in-out ml-auto flex items-center justify-center gap-2 whitespace-nowrap']) }}>
    <i class="fa-solid fa-plus"></i>
    {{ __($text) }}
</a>
@once
    @push('styles')
        <style>
            .dashboard-table-shell table.dataTable thead th {
                font-weight: 600;
                font-size: 14px;
                letter-spacing: -0.02em;
                text-transform: uppercase;
                color: var(--gray-300);
                padding: 14px 16px;
                text-align: start;
            }

            .dashboard-table-shell table.dataTable thead {
                background-color: #F1F3F5;
                border-bottom: 2px solid #E2E6EA;
            }

            .dashboard-table-shell table.dataTable thead th:last-child {
                text-align: center;
            }

            .dashboard-table-shell table.dataTable tbody td {
                font-weight: 500;
                font-size: 16px;
                letter-spacing: -0.02em;
                color: var(--gray-300);
                padding: 21px 16px;
            }

            .dashboard-table-shell table.dataTable tbody tr td.text-center {
                text-align: start !important;
            }

            .dashboard-table-shell table.dataTable tbody tr {
                border-bottom: 1px solid #E2E6EA;
                transition: all 0.1s ease;
            }

            .dashboard-table-shell table.dataTable tbody tr:hover {
                background-color: #f9fafb;
            }

            table.dataTable {
                border-collapse: collapse !important;
            }

            .dashboard-table-shell .dataTables_wrapper .dataTables_filter,
            .dashboard-table-shell .dataTables_wrapper .dataTables_length {
                display: none;
            }

            .dashboard-table-shell .dataTables_wrapper .dataTables_info,
            .dashboard-table-shell .dataTables_wrapper .dataTables_paginate {
                padding: 14px;
                color: #8D9BAD;
                font-size: 13px;
            }

            .dt-bottom-row {
                align-items: center;
                display: flex;
                justify-content: space-between;
                background: #F1F3F5;
                height: 56px;
            }

            .dataTables_info {
                font-weight: 500;
                font-size: 14px !important;
                letter-spacing: -0.02em;
                text-transform: capitalize;
                color: #8D9BAD !important;
            }

            .paging_simple_numbers {
                font-weight: 500;
                font-size: 14px !important;
                letter-spacing: -0.02em;
                text-transform: capitalize;
                color: #4A5568 !important;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current,
            .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
                color: #fff !important;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
                cursor: pointer !important;
                color: #8D9BAD !important;
            }

            .dataTables_paginate.paging_simple_numbers span {
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                color: #4A5568 !important;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button:active {
                box-shadow: inset 0 0 3px #dfdb0b !important;
            }

            .paginate_button {
                background: #E2E6EA !important;
                color: #fff !important;
                width: 24px;
                height: 24px;
                padding: 0 !important;
                border-radius: 4px;
                border: none !important;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                color: #fff !important;
                width: 24px;
                height: 24px;
                padding: 0 !important;
                border-radius: 4px;
                background: #FF6A00 !important;
                border: none !important;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .dataTables_paginate.paging_simple_numbers {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current:focus {
                outline: none;
                box-shadow: none;
            }

            .js-set-default {
                background: #FF6A00 !important;
                border: none !important;
                box-shadow: none !important;
            }

            .ring-1 {
                color: #10B981 !important;
                background: #D1FAE5 !important;
                border: none !important;
                box-shadow: none !important;
            }

            table.dataTable thead th.sorting:after,
            table.dataTable thead th.sorting_asc:after,
            table.dataTable thead th.sorting_desc:after {
                position: static;
                margin: 0;
                content: "▼";
                color: #FF6A00;
                font-size: 16px;
            }

            div.dataTables_processing > div:last-child > div {
                background: #FF6A00;
            }
        </style>
    @endpush
@endonce
