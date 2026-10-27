<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Maintenance Report') }}</title>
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
        .three-col { display: flex; gap: 16px; }
        .three-col > div { flex: 1; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Maintenance Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Scheduled') }}</div><div class="card-value">{{ $report['summary']['scheduled'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('In Progress') }}</div><div class="card-value">{{ $report['summary']['in_progress'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Completed') }}</div><div class="card-value">{{ $report['summary']['completed'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Cancelled') }}</div><div class="card-value">{{ $report['summary']['cancelled'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Cost') }}</div><div class="card-value">{{ number_format((float) $report['summary']['total_cost'], 2) }}</div></div>
    </div>

    <div class="three-col">
        <div>
            <h3>{{ __('Status Breakdown') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Status') }}</th><th>{{ __('Records') }}</th><th>{{ __('Cost') }}</th></tr></thead>
                <tbody>
                    @foreach ($report['statusBreakdown'] as $row)
                        @if ($row['records'] > 0)
                            <tr><td>{{ $row['status'] }}</td><td>{{ $row['records'] }}</td><td>{{ $row['cost'] }}</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <h3>{{ __('Site Breakdown') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Site') }}</th><th>{{ __('Records') }}</th><th>{{ __('Cost') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['siteBreakdown'] as $row)
                        <tr><td>{{ $row['site'] }}</td><td>{{ $row['records'] }}</td><td>{{ $row['cost'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>
            <h3>{{ __('Cost by Type') }}</h3>
            <table class="grid">
                <thead><tr><th>{{ __('Type') }}</th><th>{{ __('Records') }}</th><th>{{ __('Cost') }}</th></tr></thead>
                <tbody>
                    @forelse ($report['costBreakdown'] as $row)
                        <tr><td>{{ $row['type'] }}</td><td>{{ $row['records'] }}</td><td>{{ $row['cost'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" style="color:#8d9bad; padding:8px;">{{ __('No data.') }}</td></tr>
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
                    <th>{{ __('Number') }}</th>
                    <th>{{ __('Equipment') }}</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Start Date') }}</th>
                    <th>{{ __('End Date') }}</th>
                    <th>{{ __('Cost') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['records'] as $index => $record)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $record->maintenance_number }}</td>
                        <td>{{ $record->equipment?->equipment_name ?? '—' }}</td>
                        <td>{{ $record->site?->site_name ?? '—' }}</td>
                        <td>{{ str($record->maintenance_type ?? 'other')->replace('_', ' ')->title() }}</td>
                        <td>{{ \App\Enums\EquipmentMaintenanceStatus::options()[$record->status?->value ?? $record->status] ?? str($record->status?->value ?? $record->status)->replace('_', ' ')->title() }}</td>
                        <td>{{ $record->service_date?->format('d M Y') ?? '—' }}</td>
                        <td>{{ $record->completed_at?->format('d M Y') ?? '—' }}</td>
                        <td>{{ number_format((float) $record->maintenance_cost, 2) }}</td>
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
