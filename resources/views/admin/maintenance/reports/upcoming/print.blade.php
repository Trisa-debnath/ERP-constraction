<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Upcoming Maintenance Report') }}</title>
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
        .overdue { color: #b91c1c; font-weight: 700; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Upcoming Maintenance Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}</p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Overdue') }}</div><div class="card-value" style="color:#b91c1c;">{{ $report['summary']['overdue'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Due This Week') }}</div><div class="card-value">{{ $report['summary']['due_this_week'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Due This Month') }}</div><div class="card-value">{{ $report['summary']['due_this_month'] }}</div></div>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Equipment') }}</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Next Due Date') }}</th>
                    <th>{{ __('Days Remaining') }}</th>
                    <th>{{ __('Service Type') }}</th>
                    <th>{{ __('Source') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['upcomingItems'] as $index => $item)
                    <tr @if($item['is_overdue']) style="background:#fff5f5;" @endif>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['equipment']?->equipment_name ?? '—' }}</td>
                        <td>{{ $item['site'] }}</td>
                        <td>{{ $item['next_due'] }}</td>
                        <td @if($item['is_overdue']) class="overdue" @endif>
                            {{ $item['is_overdue'] ? 'OVERDUE' : ($item['days_remaining'] !== null ? $item['days_remaining'].' days' : '—') }}
                        </td>
                        <td>{{ $item['service_type'] }}</td>
                        <td>{{ $item['source'] }}</td>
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
