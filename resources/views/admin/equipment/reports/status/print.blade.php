<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Equipment Status Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; vertical-align: top; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; min-width: 100px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 20px; font-weight: 700; margin-top: 4px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Equipment Status Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Working') }}</div><div class="card-value">{{ $report['summary']['working'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Available') }}</div><div class="card-value">{{ $report['summary']['available'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Maintenance') }}</div><div class="card-value">{{ $report['summary']['under_maintenance'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('In Transit') }}</div><div class="card-value">{{ $report['summary']['in_transit'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Retired') }}</div><div class="card-value">{{ $report['summary']['retired'] }}</div></div>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Code') }}</th>
                    <th>{{ __('Equipment Name') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Current Site') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Last Activity') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['equipment'] as $index => $equipment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $equipment->equipment_code ?? '—' }}</td>
                        <td>{{ $equipment->equipment_name }}</td>
                        <td>{{ $equipment->category?->category_name ?? '—' }}</td>
                        <td>{{ $equipment->assignedSite?->site_name ?? '—' }}</td>
                        <td>{{ \App\Enums\EquipmentStatus::options()[$equipment->working_status?->value ?? $equipment->working_status] ?? str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title() }}</td>
                        <td>{{ $equipment->updated_at?->format('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
