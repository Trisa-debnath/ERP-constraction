<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Site Maintenance Report') }}</title>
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
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Site Maintenance Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Sites') }}</div><div class="card-value">{{ $report['summary']['total_sites'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Records') }}</div><div class="card-value">{{ $report['summary']['total_records'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Completed') }}</div><div class="card-value">{{ $report['summary']['total_completed'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Pending') }}</div><div class="card-value">{{ $report['summary']['total_pending'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Cost') }}</div><div class="card-value">{{ number_format($report['summary']['total_cost'], 2) }}</div></div>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Completed') }}</th>
                    <th>{{ __('Pending') }}</th>
                    <th>{{ __('In Progress') }}</th>
                    <th>{{ __('Maintenance Cost') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['siteData'] as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $row['site'] }}</strong></td>
                        <td>{{ $row['total'] }}</td>
                        <td style="color:#166534; font-weight:600;">{{ $row['completed'] }}</td>
                        <td style="color:#92400E; font-weight:600;">{{ $row['pending'] }}</td>
                        <td style="color:#1D4ED8; font-weight:600;">{{ $row['in_progress'] }}</td>
                        <td>{{ number_format($row['maintenance_cost'], 2) }}</td>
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
