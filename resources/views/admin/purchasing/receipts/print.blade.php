<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $receipt->receipt_number }}</title>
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

    <h3>{{ __('Goods Receipt') }}: {{ $receipt->receipt_number }}</h3>
    <table class="meta">
        <tr>
            <td><strong>{{ __('Reorder') }}:</strong> {{ $receipt->purchaseRequest?->reorder_number ?: '—' }}</td>
            <td><strong>{{ __('Received Date') }}:</strong> {{ $receipt->received_date?->format('d M Y') }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Site') }}:</strong> {{ $receipt->site?->site_name }}</td>
            <td><strong>{{ __('Store') }}:</strong> {{ $receipt->store?->store_name }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Supplier') }}:</strong> {{ $receipt->supplier?->supplier_name ?: '—' }}</td>
            <td><strong>{{ __('Invoice') }}:</strong> {{ $receipt->supplier_invoice_number ?: '—' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>{{ __('Material') }}</th>
                <th>{{ __('Accepted') }}</th>
                <th>{{ __('Rejected') }}</th>
                <th>{{ __('Damaged') }}</th>
                <th>{{ __('Unit Cost') }}</th>
                <th>{{ __('Accepted Cost') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receipt->items as $item)
                <tr>
                    <td>{{ $item->material?->material_name }} ({{ $item->material?->material_code }})</td>
                    <td>{{ $item->accepted_quantity }}</td>
                    <td>{{ $item->rejected_quantity }}</td>
                    <td>{{ $item->damaged_quantity }}</td>
                    <td>{{ number_format((float) $item->actual_unit_cost, 4) }}</td>
                    <td>{{ number_format((float) $item->total_cost, 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>{{ __('Remarks') }}:</strong> {{ $receipt->remarks ?: '—' }}</p>
</body>
</html>
