<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movement->movement_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 32px; }
        .actions { margin-bottom: 20px; }
        .badge { display: inline-block; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 999px; font-size: 12px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 20px; }
        .card { border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; margin-bottom: 6px; }
        .value { font-size: 15px; font-weight: 600; }
        .notes { margin-top: 24px; white-space: pre-line; }
        @media print { .actions { display: none; } body { margin: 0; padding: 24px; } }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Print</button>
    </div>

    <h1>{{ $movement->movement_number }}</h1>
    <p>{{ $movement->scenarioLabel() }} for {{ $equipment->equipment_name }} ({{ $equipment->equipment_code }})</p>
    <div class="badge">{{ str($movement->status?->value ?? $movement->status)->replace('_', ' ') }}</div>

    <div class="grid">
        <div class="card">
            <div class="label">Source</div>
            <div class="value">{{ $movement->sourceSite?->site_name ?? 'Unassigned' }}</div>
            <div>{{ $movement->sourceStore?->store_name ?? 'No store selected' }}</div>
        </div>
        <div class="card">
            <div class="label">Destination</div>
            <div class="value">{{ $movement->destinationSite?->site_name ?? 'Central pool / return' }}</div>
            <div>{{ $movement->destinationStore?->store_name ?? 'No store selected' }}</div>
        </div>
        <div class="card">
            <div class="label">Dispatch Time</div>
            <div class="value">{{ $movement->movement_date?->format('d M Y') }} {{ $movement->movement_time }}</div>
        </div>
        <div class="card">
            <div class="label">Approved By</div>
            <div class="value">{{ $movement->approver?->name ?? 'Pending' }}</div>
        </div>
        <div class="card">
            <div class="label">Dispatch Meter</div>
            <div class="value">
                Mileage: {{ $movement->mileage_reading !== null ? number_format((float) $movement->mileage_reading, 2) : '—' }}
                <br>
                Hour meter: {{ $movement->hour_meter_reading !== null ? number_format((float) $movement->hour_meter_reading, 2) : '—' }}
            </div>
        </div>
        <div class="card">
            <div class="label">Arrival Meter</div>
            <div class="value">
                Mileage: {{ $movement->receipt_mileage_reading !== null ? number_format((float) $movement->receipt_mileage_reading, 2) : '—' }}
                <br>
                Hour meter: {{ $movement->receipt_hour_meter_reading !== null ? number_format((float) $movement->receipt_hour_meter_reading, 2) : '—' }}
            </div>
        </div>
    </div>

    <div class="notes">
        <strong>Dispatch remarks:</strong>
        <div>{{ $movement->remarks ?: '—' }}</div>
    </div>

    <div class="notes">
        <strong>Arrival discrepancies:</strong>
        <div>{{ $movement->discrepancy_notes ?: '—' }}</div>
    </div>
</body>
</html>
