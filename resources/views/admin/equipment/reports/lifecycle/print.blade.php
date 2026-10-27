<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Equipment Lifecycle Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; vertical-align: top; }
        .summary-row { display: flex; gap: 24px; flex-wrap: wrap; margin-bottom: 20px; }
        .summary-item { }
        .summary-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .summary-value { font-size: 14px; font-weight: 600; margin-top: 2px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    @if ($report['equipment'])
        @php $equipment = $report['equipment']; @endphp
        <h1>{{ __('Equipment Lifecycle Report') }}: {{ $equipment->equipment_name }}</h1>
        <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
            @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
                | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
            @endif
        </p>

        <div class="summary-row">
            <div class="summary-item"><div class="summary-label">{{ __('Code') }}</div><div class="summary-value">{{ $equipment->equipment_code ?? '—' }}</div></div>
            <div class="summary-item"><div class="summary-label">{{ __('Category') }}</div><div class="summary-value">{{ $equipment->category?->category_name ?? '—' }}</div></div>
            <div class="summary-item"><div class="summary-label">{{ __('Current Site') }}</div><div class="summary-value">{{ $equipment->assignedSite?->site_name ?? 'Unassigned' }}</div></div>
            <div class="summary-item"><div class="summary-label">{{ __('Status') }}</div><div class="summary-value">{{ \App\Enums\EquipmentStatus::options()[$equipment->working_status?->value ?? $equipment->working_status] ?? str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title() }}</div></div>
        </div>

        <div class="section">
            <h3>{{ __('Activity Timeline') }}</h3>
            <table class="grid">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Activity Type') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Site') }}</th>
                        <th>{{ __('Reference') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report['timeline'] as $entry)
                        <tr>
                            <td style="white-space:nowrap">{{ isset($entry['date']) ? (is_string($entry['date']) ? $entry['date'] : $entry['date']?->format('d M Y H:i')) : '—' }}</td>
                            <td>{{ $entry['type'] }}</td>
                            <td>{{ $entry['description'] }}</td>
                            <td>{{ $entry['site'] }}</td>
                            <td>{{ $entry['reference'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No activity records.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <h1>{{ __('Equipment Lifecycle Report') }}</h1>
        <p class="muted">{{ __('No equipment selected.') }}</p>
    @endif

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
