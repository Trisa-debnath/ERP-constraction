<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Downtime Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; min-width: 100px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 18px; font-weight: 700; margin-top: 4px; }
        .two-col { display: flex; gap: 24px; }
        .two-col > div { flex: 1; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Downtime Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Incidents') }}</div><div class="card-value">{{ $report['summary']['total_incidents'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Downtime Hrs') }}</div><div class="card-value">{{ $report['summary']['total_downtime_hrs'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Avg Downtime Hrs') }}</div><div class="card-value">{{ $report['summary']['avg_downtime_hrs'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Active Incidents') }}</div><div class="card-value">{{ $report['summary']['active_incidents'] }}</div></div>
    </div>

    <div class="two-col">
        <div>
            <h3>{{ __('Site-wise Downtime') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Site') }}</th><th>{{ __('Incidents') }}</th><th>{{ __('Total Hrs') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['siteDowntime'] as $row)
                        <tr><td>{{ $row['site'] }}</td><td>{{ $row['incidents'] }}</td><td>{{ $row['total_downtime_hrs'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>
            <h3>{{ __('Most Affected Equipment') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Equipment') }}</th><th>{{ __('Incidents') }}</th><th>{{ __('Total Hrs') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['equipmentDowntime']->take(10) as $row)
                        <tr><td>{{ $row['equipment'] }}</td><td>{{ $row['incidents'] }}</td><td>{{ $row['total_downtime_hrs'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section">
        <h3>{{ __('Downtime Detail') }}</h3>
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th><th>{{ __('Equipment') }}</th><th>{{ __('Site') }}</th>
                    <th>{{ __('Hours') }}</th><th>{{ __('Days') }}</th><th>{{ __('Reason') }}</th>
                    <th>{{ __('Start') }}</th><th>{{ __('End') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['downtimeData'] as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row['record']->equipment?->equipment_name ?? '—' }}</td>
                        <td>{{ $row['record']->site?->site_name ?? '—' }}</td>
                        <td>{{ $row['downtime_hrs'] }}</td>
                        <td>{{ $row['downtime_days'] }}</td>
                        <td>{{ $row['reason'] }}</td>
                        <td>{{ $row['record']->started_at?->format('d M Y') ?? '—' }}</td>
                        <td>{{ $row['is_completed'] ? ($row['record']->completed_at?->format('d M Y') ?? '—') : 'Ongoing' }}</td>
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
