<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Equipment Utilization Report') }}</title>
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
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Equipment Utilization Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        | {{ __('Period') }}: {{ $report['date_from'] }} – {{ $report['date_to'] }}
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Equipment') }}</div><div class="card-value">{{ $report['summary']['total_equipment'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Avg Utilization') }}</div><div class="card-value">{{ $report['summary']['avg_utilization'] }}%</div></div>
        <div class="card"><div class="card-label">{{ __('Available Hours') }}</div><div class="card-value">{{ $report['summary']['total_available_hrs'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Used Hours') }}</div><div class="card-value">{{ $report['summary']['total_used_hrs'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('High Utilization') }}</div><div class="card-value">{{ $report['summary']['high_utilization'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Low Utilization') }}</div><div class="card-value">{{ $report['summary']['low_utilization'] }}</div></div>
    </div>

    @if ($report['siteSummary']->isNotEmpty())
        <div class="section">
            <h3>{{ __('Site-wise Utilization Summary') }}</h3>
            <table class="grid">
                <thead>
                    <tr>
                        <th>{{ __('Site') }}</th>
                        <th>{{ __('Equipment Count') }}</th>
                        <th>{{ __('Total Used Hours') }}</th>
                        <th>{{ __('Avg Utilization %') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($report['siteSummary'] as $row)
                        <tr>
                            <td>{{ $row['site'] }}</td>
                            <td>{{ $row['equipment_count'] }}</td>
                            <td>{{ $row['total_used_hrs'] }} hrs</td>
                            <td>{{ $row['avg_utilization'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section">
        <h3>{{ __('Equipment Utilization Detail') }}</h3>
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Code') }}</th>
                    <th>{{ __('Equipment Name') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Available Hrs') }}</th>
                    <th>{{ __('Used Hrs') }}</th>
                    <th>{{ __('Idle Hrs') }}</th>
                    <th>{{ __('Utilization %') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['equipmentData'] as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row['equipment']->equipment_code ?? '—' }}</td>
                        <td>{{ $row['equipment']->equipment_name }}</td>
                        <td>{{ $row['equipment']->category?->category_name ?? '—' }}</td>
                        <td>{{ $row['equipment']->assignedSite?->site_name ?? '—' }}</td>
                        <td>{{ $row['available_hours'] }}</td>
                        <td>{{ $row['used_hours'] }}</td>
                        <td>{{ $row['idle_hours'] }}</td>
                        <td>{{ $row['utilization_pct'] }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
