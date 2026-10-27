<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Maintenance Summary Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; min-width: 100px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 20px; font-weight: 700; margin-top: 4px; }
        .two-col { display: flex; gap: 24px; }
        .two-col > div { flex: 1; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Maintenance Summary Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Pending') }}</div><div class="card-value">{{ $report['summary']['pending'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('In Progress') }}</div><div class="card-value">{{ $report['summary']['in_progress'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Completed') }}</div><div class="card-value">{{ $report['summary']['completed'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Overdue') }}</div><div class="card-value">{{ $report['summary']['overdue'] }}</div></div>
    </div>

    <div class="two-col">
        <div>
            <h3>{{ __('Status Breakdown') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Status') }}</th><th>{{ __('Count') }}</th></tr></thead>
                <tbody>
                    @foreach ($report['statusBreakdown'] as $row)
                        @if ($row['records'] > 0)
                            <tr><td>{{ $row['status'] }}</td><td>{{ $row['records'] }}</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <h3>{{ __('Site-wise Summary') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Site') }}</th><th>{{ __('Total') }}</th><th>{{ __('Completed') }}</th><th>{{ __('Pending') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['siteBreakdown'] as $row)
                        <tr><td>{{ $row['site'] }}</td><td>{{ $row['total'] }}</td><td>{{ $row['completed'] }}</td><td>{{ $row['pending'] }}</td></tr>
                    @empty
                        <tr><td colspan="4" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section">
        <h3>{{ __('Maintenance Records') }}</h3>
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Maintenance No.') }}</th>
                    <th>{{ __('Equipment') }}</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Service Date') }}</th>
                    <th>{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['records'] as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $r->maintenance_number }}</td>
                        <td>{{ $r->equipment?->equipment_name ?? '—' }}</td>
                        <td>{{ $r->site?->site_name ?? 'Unassigned' }}</td>
                        <td>{{ str($r->maintenance_type ?? 'other')->replace('_', ' ')->title() }}</td>
                        <td>{{ $r->service_date?->format('d M Y') ?? '—' }}</td>
                        <td>{{ \App\Enums\EquipmentMaintenanceStatus::options()[$r->status?->value ?? $r->status] ?? str($r->status?->value ?? $r->status)->replace('_', ' ')->title() }}</td>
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
