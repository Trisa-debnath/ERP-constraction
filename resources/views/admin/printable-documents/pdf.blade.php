<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $snapshot['document_number'] ?? 'document' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        .header, .section { margin-bottom: 18px; }
        .title { font-size: 20px; font-weight: 700; }
        .subtle { color: #64748b; }
        .meta, .grid { width: 100%; border-collapse: collapse; }
        .meta td { padding: 4px 0; vertical-align: top; }
        .grid th, .grid td { border: 1px solid #dbe3ea; padding: 8px 10px; vertical-align: top; }
        .grid th { background: #f8fafc; text-align: left; }
        .section-title { font-size: 14px; font-weight: 700; margin-bottom: 8px; }
        .signature-box { width: 31%; display: inline-block; vertical-align: top; margin-right: 2%; }
        .signature-line { border-top: 1px solid #94a3b8; margin-top: 30px; padding-top: 6px; }
        .small { font-size: 10px; }
        .pill { display: inline-block; border: 1px solid #cbd5e1; border-radius: 999px; padding: 4px 10px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $companyProfile?->company_name ?? 'CapitalIcon Construction' }}</div>
        <div class="subtle">{{ $companyProfile?->address }}</div>
        <div class="subtle">{{ trim(($companyProfile?->phone ?? '').' '.($companyProfile?->email ? '· '.$companyProfile->email : '')) }}</div>
    </div>

    <div class="section">
        <div class="title" style="font-size: 18px;">{{ $snapshot['title'] ?? __('Document') }}</div>
        <div class="subtle">{{ $snapshot['site_name'] ?? __('No Site') }}{{ !empty($snapshot['project_name']) ? ' · '.$snapshot['project_name'] : '' }}</div>
        <div style="margin-top: 8px;">
            <span class="pill">{{ $snapshot['document_number'] ?? '—' }}</span>
            {{-- <span class="pill">{{ $snapshot['record_status'] ?? '—' }}</span> --}}
        </div>
    </div>

    <table class="meta section">
        <tr>
            <td width="33%"><strong>{{ __('Document Number') }}:</strong> {{ $snapshot['document_number'] ?? '—' }}</td>
            <td width="33%"><strong>{{ __('Record Date') }}:</strong> {{ !empty($snapshot['record_date']) ? \Illuminate\Support\Carbon::parse($snapshot['record_date'])->format('d M Y') : '—' }}</td>
            <td width="34%"><strong>{{ __('Print Date') }}:</strong> {{ $snapshot['print_date'] ?? '—' }}</td>
        </tr>
        @foreach (($snapshot['details'] ?? []) as $label => $value)
            <tr>
                <td colspan="3"><strong>{{ $label }}:</strong> {{ filled($value) ? $value : '—' }}</td>
            </tr>
        @endforeach
    </table>

    @if (! empty($snapshot['line_items']))
        <div class="section">
            <div class="section-title">{{ __('Details') }}</div>
            <table class="grid">
                <thead>
                    <tr>
                        @foreach (array_keys($snapshot['line_items'][0]) as $column)
                            <th>{{ str($column)->replace('_', ' ')->title() }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($snapshot['line_items'] as $item)
                        <tr>
                            @foreach ($item as $value)
                                <td>{{ filled($value) ? $value : '—' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section">
        <div class="section-title">{{ __('Approval History') }}</div>
        <table class="grid">
            <thead>
                <tr>
                    <th>{{ __('Step') }}</th>
                    <th>{{ __('Decision') }}</th>
                    <th>{{ __('Actor') }}</th>
                    <th>{{ __('Acted At') }}</th>
                    <th>{{ __('Remarks') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse (($snapshot['approval_history'] ?? []) as $history)
                    <tr>
                        <td>{{ $history['step'] ?? '—' }}</td>
                        <td>{{ $history['decision'] ?? '—' }}</td>
                        <td>{{ $history['actor'] ?? '—' }}</td>
                        <td>{{ $history['acted_at'] ?? '—' }}</td>
                        <td>{{ $history['remarks'] ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">{{ __('No approval history available.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">{{ __('Remarks') }}</div>
        <div>{{ $snapshot['remarks'] ?: '—' }}</div>
    </div>

    <div class="section">
        @foreach (($snapshot['signatures'] ?? []) as $signature)
            <div class="signature-box">
                <div class="signature-line">
                    <div><strong>{{ $signature['role'] ?? __('Signature') }}</strong></div>
                    <div>{{ $signature['name'] ?? '—' }}</div>
                    <div class="small subtle">{{ str($signature['mode'] ?? 'physical_placeholder')->replace('_', ' ')->title() }}</div>
                    <div class="small subtle">{{ $signature['signed_at'] ?? __('Pending signature') }}</div>
                    @if (! empty($signature['typed_acknowledgement']))
                        <div class="small">{{ $signature['typed_acknowledgement'] }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="section small subtle">
        {{ __('Checksum') }}: {{ $snapshot['source_snapshot_hash'] ?? __('Generated at filing time') }}
        · {{ __('Template Version') }}: {{ $snapshot['template_version'] ?? 'v1' }}
    </div>
</body>
</html>
