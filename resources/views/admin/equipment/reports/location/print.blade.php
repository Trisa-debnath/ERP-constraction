<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Current Location Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: 600; color: #475467; }
        .grid td { border: 1px solid #e2e8f0; padding: 8px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 16px; }
        .card-label { font-size: 10px; text-transform: uppercase; color: #8d9bad; }
        .card-value { font-size: 20px; font-weight: 700; margin-top: 4px; }
        @media print { body { margin: 8px; } }
    </style>
</head>
<body>
    <h1>{{ __('Current Location Report') }}</h1>
    <p class="muted">{{ __('Generated') }}: {{ now()->format('d M Y, h:i A') }}</p>

    <div class="summary">
        <div class="card"><div class="card-label">{{ __('Total') }}</div><div class="card-value">{{ $report['summary']['total'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Assigned') }}</div><div class="card-value">{{ $report['summary']['assigned'] }}</div></div>
        <div class="card"><div class="card-label">{{ __('Unassigned') }}</div><div class="card-value">{{ $report['summary']['unassigned'] }}</div></div>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Code') }}</th>
                    <th>{{ __('Equipment Name') }}</th>
                    <th>{{ __('Current Site') }}</th>
                    <th>{{ __('Assigned Since') }}</th>
                    <th>{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report['equipment'] as $index => $equipment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $equipment->equipment_code ?? '—' }}</td>
                        <td>{{ $equipment->equipment_name }}</td>
                        <td>{{ $equipment->assignedSite?->site_name ?? 'Unassigned' }}</td>
                        <td>{{ $equipment->assignments->first()?->assigned_from?->format('d M Y') ?? '—' }}</td>
                        <td>{{ \App\Enums\EquipmentStatus::options()[$equipment->working_status?->value ?? $equipment->working_status] ?? str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title() }}</td>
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
