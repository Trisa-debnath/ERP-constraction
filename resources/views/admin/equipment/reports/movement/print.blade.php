<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Movement Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 20px; font-weight: 700; margin-top: 4px; }
        .two-col { display: flex; gap: 24px; }
        .two-col > div { flex: 1; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Movement Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Completed') }}</div><div class="card-value">{{ $report['summary']['completed'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('In Transit') }}</div><div class="card-value">{{ $report['summary']['in_transit'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Cancelled') }}</div><div class="card-value">{{ $report['summary']['cancelled'] }}</div></div>
    </div>

    <div class="two-col">
        <div>
            <h3>{{ __('Status Breakdown') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Status') }}</th><th>{{ __('Count') }}</th></tr></thead>
                <tbody>
                    @foreach ($report['statusBreakdown'] as $row)
                        @if ($row['count'] > 0)
                            <tr><td>{{ $row['status'] }}</td><td>{{ $row['count'] }}</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <h3>{{ __('Route Breakdown') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Route') }}</th><th>{{ __('Movements') }}</th><th>{{ __('Completed') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['routeBreakdown'] as $row)
                        <tr><td>{{ $row['route'] }}</td><td>{{ $row['movements'] }}</td><td>{{ $row['completed'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section">
        <h3>{{ __('Movement Records') }}</h3>
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Movement Number') }}</th>
                    <th>{{ __('Equipment') }}</th>
                    <th>{{ __('Source Site') }}</th>
                    <th>{{ __('Destination Site') }}</th>
                    <th>{{ __('Dispatch Date') }}</th>
                    <th>{{ __('Arrival Date') }}</th>
                    <th>{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['movements'] as $index => $movement)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $movement->movement_number }}</td>
                        <td>{{ $movement->equipment?->equipment_name ?? '—' }}</td>
                        <td>{{ $movement->sourceSite?->site_name ?? '—' }}</td>
                        <td>{{ $movement->destinationSite?->site_name ?? '—' }}</td>
                        <td>{{ $movement->movement_date?->format('d M Y') ?? '—' }}</td>
                        <td>{{ $movement->received_at?->format('d M Y') ?? '—' }}</td>
                        <td>{{ \App\Enums\EquipmentMovementStatus::options()[$movement->status?->value ?? $movement->status] ?? str($movement->status?->value ?? $movement->status)->replace('_', ' ')->title() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
