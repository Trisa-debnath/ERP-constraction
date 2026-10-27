<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Service History Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 7px; text-align: left; font-weight: 600; color: #475467; font-size: 11px; }
        .grid td { border: 1px solid #e2e8f0; padding: 7px; font-size: 11px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; min-width: 120px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 18px; font-weight: 700; margin-top: 4px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Service History Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}
        @if (filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null))
            | {{ __('Period') }}: {{ $filters['date_from'] ?? '—' }} – {{ $filters['date_to'] ?? '—' }}
        @endif
    </p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total Services') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Total Cost') }}</div><div class="card-value">{{ number_format($report['summary']['total_cost'], 2) }}</div></div>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Maint. No.') }}</th>
                    <th>{{ __('Equipment') }}</th>
                    <th>{{ __('Site') }}</th>
                    <th>{{ __('Service Date') }}</th>
                    <th>{{ __('Service Type') }}</th>
                    <th>{{ __('Technician') }}</th>
                    <th>{{ __('Cost') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Remarks') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['records'] as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $r->maintenance_number }}</td>
                        <td>{{ $r->equipment?->equipment_name ?? '—' }}</td>
                        <td>{{ $r->site?->site_name ?? 'Unassigned' }}</td>
                        <td>{{ $r->service_date?->format('d M Y') ?? '—' }}</td>
                        <td>{{ str($r->maintenance_type ?? 'other')->replace('_', ' ')->title() }}</td>
                        <td>{{ $r->technician_vendor_name ?? '—' }}</td>
                        <td>{{ number_format((float) $r->maintenance_cost, 2) }}</td>
                        <td>{{ \App\Enums\EquipmentMaintenanceStatus::options()[$r->status?->value ?? $r->status] ?? str($r->status?->value ?? $r->status)->replace('_', ' ')->title() }}</td>
                        <td>{{ str($r->remarks ?? '—')->limit(40) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align:center; color:#8d9bad; padding:16px;">{{ __('No data.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
