<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Maintenance Cost Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; min-width: 120px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 18px; font-weight: 700; margin-top: 4px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Maintenance Cost Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Records') }}</div><div class="card-value">{{ $report['summary']['total_records'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Maintenance') }}</div><div class="card-value">{{ number_format($report['summary']['total_maintenance'], 2) }}</div></div>
        <div class="card"><div class="card-label">{{ __('Avg Cost / Job') }}</div><div class="card-value">{{ number_format($report['summary']['avg_cost_per_job'], 2) }}</div></div>
    </div>

    @if ($report['siteCosts']->isNotEmpty())
        <div class="section">
            <h3>{{ __('Site-wise Maintenance Cost') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Site') }}</th><th>{{ __('Records') }}</th><th>{{ __('Total Cost') }}</th></tr></thead>
                <tbody>
                    @foreach ($report['siteCosts'] as $row)
                        <tr><td>{{ $row['site'] }}</td><td>{{ $row['records'] }}</td><td><strong>{{ number_format($row['total_cost'], 2) }}</strong></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section">
        <h3>{{ __('Equipment-wise Maintenance Cost') }}</h3>
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th><th>{{ __('Equipment') }}</th><th>{{ __('Site') }}</th>
                    <th>{{ __('Records') }}</th><th>{{ __('Maintenance Cost') }}</th><th>{{ __('Total Cost') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['equipmentCosts'] as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td><td>{{ $row['equipment'] }}</td><td>{{ $row['site'] }}</td>
                        <td>{{ $row['records'] }}</td><td>{{ number_format($row['maintenance_cost'], 2) }}</td>
                        <td><strong>{{ number_format($row['total_cost'], 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
