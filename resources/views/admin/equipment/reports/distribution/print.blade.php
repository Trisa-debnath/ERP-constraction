<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Site Distribution Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid th.right, .grid td.right { text-align: right; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .grid tfoot td { background: #f8fafc; font-weight: 600; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 20px; font-weight: 700; margin-top: 4px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Site Distribution Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}</p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Sites') }}</div><div class="card-value">{{ $report['summary']['total_sites'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Equipment') }}</div><div class="card-value">{{ $report['summary']['total_equipment'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Avg per Site') }}</div><div class="card-value">{{ $report['summary']['avg_per_site'] }}</div></div>
    </div>

    <table class="grid">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Site') }}</th>
                <th class="right">{{ __('Total') }}</th>
                <th class="right">{{ __('Working') }}</th>
                <th class="right">{{ __('Maintenance') }}</th>
                <th class="right">{{ __('Available') }}</th>
                <th class="right">{{ __('In Transit') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['site'] }}</td>
                    <td class="right">{{ $row['total'] }}</td>
                    <td class="right">{{ $row['working'] }}</td>
                    <td class="right">{{ $row['maintenance'] }}</td>
                    <td class="right">{{ $row['available'] }}</td>
                    <td class="right">{{ $row['in_transit'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
            @endforelse
        </tbody>
        @if ($report['rows']->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="2">{{ __('Total') }}</td>
                    <td class="right">{{ $report['rows']->sum('total') }}</td>
                    <td class="right">{{ $report['rows']->sum('working') }}</td>
                    <td class="right">{{ $report['rows']->sum('maintenance') }}</td>
                    <td class="right">{{ $report['rows']->sum('available') }}</td>
                    <td class="right">{{ $report['rows']->sum('in_transit') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
