<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $issueRequest->issue_request_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        .header, .section { margin-bottom: 24px; }
        .title { font-size: 20px; font-weight: 700; margin-bottom: 6px; }
        .muted { color: #64748b; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td, .grid th { border: 1px solid #dbe3ea; padding: 8px 10px; }
        .grid th { background: #f8fafc; text-align: left; }
        .meta td { border: none; padding: 4px 0; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $companyProfile?->company_name ?? 'CapitalIcon Construction' }}</div>
        <div class="muted">{{ __('Material Issue Receipt') }}</div>
    </div>

    <div class="section">
        <table class="meta">
            <tr><td><strong>{{ __('Issue Number') }}:</strong></td><td>{{ $issueRequest->issue_request_number }}</td></tr>
            <tr><td><strong>{{ __('Confirmation Receipt') }}:</strong></td><td>{{ $issueRequest->confirmation_receipt_number ?: '—' }}</td></tr>
            <tr><td><strong>{{ __('Issue Receipt') }}:</strong></td><td>{{ $issueRequest->receipt?->receipt_number ?: '—' }}</td></tr>
            <tr><td><strong>{{ __('Site / Store') }}:</strong></td><td>{{ $issueRequest->site?->site_name }} / {{ $issueRequest->store?->store_name }}</td></tr>
            <tr><td><strong>{{ __('Requester') }}:</strong></td><td>{{ $issueRequest->requester?->name }}</td></tr>
            <tr><td><strong>{{ __('Receiver') }}:</strong></td><td>{{ $issueRequest->receipt?->receiver_name ?: $issueRequest->receiver_name ?: $issueRequest->requestedForEmployee?->name ?: '—' }}</td></tr>
            <tr><td><strong>{{ __('Issue Date') }}:</strong></td><td>{{ $issueRequest->receipt?->issue_date?->format('d M Y') ?: ($issueRequest->issue_date?->format('d M Y') ?: '—') }}</td></tr>
            <tr><td><strong>{{ __('Status') }}:</strong></td><td>{{ str_replace('_', ' ', $issueRequest->status?->value ?? $issueRequest->status) }}</td></tr>
        </table>
    </div>

    <div class="section">
        <table class="grid">
            <thead>
                <tr>
                    <th>{{ __('Material') }}</th>
                    <th>{{ __('Requested') }}</th>
                    <th>{{ __('Approved') }}</th>
                    <th>{{ __('Confirmed') }}</th>
                    <th>{{ __('Issued') }}</th>
                    <th>{{ __('Returned') }}</th>
                    <th>{{ __('Net Issued') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($issueRequest->items as $item)
                    <tr>
                        <td>{{ $item->material?->material_name }} ({{ $item->material?->material_code }})</td>
                        <td>{{ $item->quantity_requested }}</td>
                        <td>{{ $item->quantity_approved }}</td>
                        <td>{{ $item->quantity_confirmed }}</td>
                        <td>{{ $item->quantity_issued }}</td>
                        <td>{{ $item->quantity_returned_total }}</td>
                        <td>{{ $item->netIssued() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <strong>{{ __('Purpose of Use') }}</strong>
        <div>{{ $issueRequest->purpose_of_use }}</div>
    </div>

    @if ($issueRequest->remarks)
        <div class="section">
            <strong>{{ __('Remarks') }}</strong>
            <div>{{ $issueRequest->remarks }}</div>
        </div>
    @endif
</body>
</html>
