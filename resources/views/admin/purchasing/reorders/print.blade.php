<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $purchaseRequest->reorder_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 32px; }
        .header, .meta, table { width: 100%; }
        .header { margin-bottom: 24px; }
        .meta td { padding: 6px 0; vertical-align: top; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background: #f8fafc; }
        .actions { margin-bottom: 16px; }
        @media print { .actions { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="header">
        <h2>{{ $companyProfile?->company_name ?: __('CapitalIcon Construction') }}</h2>
        <div>{{ $companyProfile?->address }}</div>
        <div>{{ $companyProfile?->phone }} {{ $companyProfile?->email ? '· '.$companyProfile->email : '' }}</div>
    </div>

    <h3>{{ __('Purchase Reorder Request') }}: {{ $purchaseRequest->reorder_number }}</h3>
    <table class="meta">
        <tr>
            <td><strong>{{ __('Site') }}:</strong> {{ $purchaseRequest->site?->site_name }}</td>
            <td><strong>{{ __('Store') }}:</strong> {{ $purchaseRequest->store?->store_name }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Requested By') }}:</strong> {{ $purchaseRequest->requester?->name }}</td>
            <td><strong>{{ __('Status') }}:</strong> {{ str_replace('_', ' ', $purchaseRequest->status?->value ?? $purchaseRequest->status) }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Required Date') }}:</strong> {{ $purchaseRequest->required_date?->format('d M Y') ?: '—' }}</td>
            <td><strong>{{ __('Supplier') }}:</strong> {{ $purchaseRequest->supplier?->supplier_name ?: '—' }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Authorized By') }}:</strong> {{ $purchaseRequest->authorizer?->name ?: '—' }}</td>
            <td></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>{{ __('Material') }}</th>
                <th>{{ __('Current Stock') }}</th>
                <th>{{ __('Reorder Level') }}</th>
                <th>{{ __('Requested Qty') }}</th>
                <th>{{ __('Supplier') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseRequest->items as $item)
                <tr>
                    <td>{{ $item->material?->material_name }} ({{ $item->material?->material_code }})</td>
                    <td>{{ $item->current_stock }}</td>
                    <td>{{ $item->reorder_level }}</td>
                    <td>{{ $item->approved_quantity ?: $item->requested_quantity }}</td>
                    <td>{{ $item->supplier?->supplier_name ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>{{ __('Notes') }}:</strong> {{ $purchaseRequest->remarks ?: '—' }}</p>
</body>
</html>
