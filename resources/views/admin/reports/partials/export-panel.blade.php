<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h3 class="text-lg font-semibold text-[#0F172A]">{{ __('Exports') }}</h3>
            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Generate PDF, Excel, or CSV copies. Larger result sets are queued and become downloadable here after processing.') }}</p>
        </div>
    </div>

    @can('admin.reports.exports.store')
        <form method="POST" action="{{ route('admin.reports.exports.store') }}" class="rounded-2xl border border-dashed border-blue-300 bg-blue-50/20 p-5">
            @csrf
            <input type="hidden" name="report_type" value="{{ $reportType }}">
            @foreach ($filters as $key => $value)
                @if (! is_array($value) && filled($value))
                    <input type="hidden" name="filters[{{ $key }}]" value="{{ $value }}">
                @endif
            @endforeach
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <p class="text-sm text-[#8D9BAD]">{{ __('Exports expire after 7 days and downloads are access-controlled.') }}</p>
                <div class="flex items-center gap-3 flex-wrap">
                    @foreach (\App\Enums\ReportExportFormat::options() as $value => $label)
                        <button type="submit" name="format" value="{{ $value }}" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">
                            {{ __('Export :label', ['label' => $label]) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </form>
    @endcan

    <div class="space-y-3">
        @forelse ($recentExports as $reportExport)
            <div class="rounded-xl border border-[#E2E6EA] px-4 py-4 flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <div class="font-semibold text-[#0F172A]">{{ strtoupper($reportExport->format->value) }} · {{ str($reportExport->report_type)->replace('_', ' ')->title() }}</div>
                    <div class="text-sm text-[#8D9BAD] mt-1">
                        {{ $reportExport->requested_at?->format('d M Y, h:i A') }}
                        @if ($reportExport->completed_at)
                            · {{ __('Completed') }} {{ $reportExport->completed_at->format('d M Y, h:i A') }}
                        @endif
                    </div>
                    @if ($reportExport->failure_reason)
                        <div class="text-sm text-[#B91C1C] mt-1">{{ $reportExport->failure_reason }}</div>
                    @endif
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $reportExport->status->value === 'completed' ? 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]' : ($reportExport->status->value === 'failed' ? 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]') }}">
                        {{ ucfirst($reportExport->status->value) }}
                    </span>
                    @if ($reportExport->status->value === 'completed')
                        @can('admin.reports.exports.download')
                            <a href="{{ route('admin.reports.exports.download', $reportExport) }}" class="inline-flex items-center rounded-full border border-[#E2E6EA] px-3 py-2 text-sm font-medium text-[#475467]">
                                {{ __('Download') }}
                            </a>
                        @endcan
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                {{ __('No exports requested yet.') }}
            </div>
        @endforelse
    </div>
</div>
