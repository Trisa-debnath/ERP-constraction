<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->report_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 0 0 8px; }
        .muted { color: #64748b; }
        .section { margin-top: 24px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid th, .grid td { border: 1px solid #cbd5e1; padding: 8px; vertical-align: top; }
        .badge { display: inline-block; padding: 4px 10px; border: 1px solid #cbd5e1; border-radius: 999px; font-size: 11px; }
        .two-col { width: 100%; }
        .two-col td { width: 50%; vertical-align: top; padding-right: 12px; }
        .pre { white-space: pre-line; }
    </style>
</head>
<body>
    <h1>{{ $report->report_number }}</h1>
    <p class="muted">
        {{ $report->site?->site_name }} | {{ $periodTypes[$report->period_type->value] ?? $report->period_type->value }} |
        {{ $report->report_date?->format('d M Y') }}
    </p>
    <p>
        <span class="badge">{{ $statuses[$report->status->value] ?? $report->status->value }}</span>
        <span class="badge">Progress: {{ number_format((float) ($report->progress_percentage ?? 0), 2) }}%</span>
        <span class="badge">Prepared By: {{ $report->preparedBy?->name ?? '—' }}</span>
    </p>

    <div class="section">
        <h3>Workflow Summary</h3>
        <table class="grid">
            <tr>
                <th>Prepared By</th>
                <th>Submitted By</th>
                <th>Reviewed By</th>
                <th>Approved By</th>
            </tr>
            <tr>
                <td>{{ $report->preparedBy?->name ?? '—' }}</td>
                <td>{{ $report->submittedBy?->name ?? '—' }}</td>
                <td>{{ $report->reviewedBy?->name ?? '—' }}</td>
                <td>{{ $report->approvedBy?->name ?? '—' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <table class="two-col">
            <tr>
                <td>
                    <h3>Work Completed</h3>
                    <div class="pre">{{ $report->work_completed ?: '—' }}</div>
                </td>
                <td>
                    <h3>Work In Progress</h3>
                    <div class="pre">{{ $report->work_in_progress ?: '—' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Activities</h3>
        <table class="grid">
            <tr>
                <th>Activity</th>
                <th>Area</th>
                <th>Planned</th>
                <th>Completed</th>
                <th>Completion %</th>
            </tr>
            @foreach ($report->workItems as $item)
                <tr>
                    <td>{{ $item->activity_name }}</td>
                    <td>{{ $item->location_or_area ?: '—' }}</td>
                    <td>{{ $item->planned_quantity ?? '—' }} {{ $item->unit ?: '' }}</td>
                    <td>{{ $item->completed_quantity ?? '—' }} {{ $item->unit ?: '' }}</td>
                    <td>{{ number_format((float) ($item->completion_percentage ?? 0), 2) }}%</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="section">
        <h3>Issues</h3>
        <table class="grid">
            <tr>
                <th>Issue</th>
                <th>Area</th>
                <th>Impact</th>
                <th>Resolution Plan</th>
            </tr>
            @foreach ($report->issueItems as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->location_or_area ?: '—' }}</td>
                    <td>{{ $item->impact_summary ?: '—' }}</td>
                    <td>{{ $item->resolution_plan ?: '—' }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="section">
        <h3>Status History</h3>
        <table class="grid">
            <tr>
                <th>Action</th>
                <th>From</th>
                <th>To</th>
                <th>Actor</th>
                <th>Remarks</th>
                <th>Date</th>
            </tr>
            @foreach ($report->statusHistories as $history)
                <tr>
                    <td>{{ str($history->action)->replace('-', ' ')->title() }}</td>
                    <td>{{ $history->from_status?->value ? ($statuses[$history->from_status->value] ?? $history->from_status->value) : '—' }}</td>
                    <td>{{ $statuses[$history->to_status->value] ?? $history->to_status->value }}</td>
                    <td>{{ $history->actor?->name ?? 'System' }}</td>
                    <td>{{ $history->remarks ?: '—' }}</td>
                    <td>{{ $history->acted_at?->format('d M Y h:i A') }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
