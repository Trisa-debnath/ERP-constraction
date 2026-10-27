@php
    $ext           = strtolower($attachment->file_extension);
    $isPreviewable = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf'], true);
    $downloadRoute = route('admin.attachments.download', $attachment);
    $sourceType    = class_basename($attachment->attachable_type ?? '');
    $sourceLabel   = str($sourceType)->snake()->replace('_', ' ')->title()->toString();
    $folderName    = $attachment->mediaFolder?->name;

    $extColors = match (true) {
        in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']) => ['bg' => 'bg-[#EFF6FF]', 'text' => 'text-[#1D4ED8]'],
        $ext === 'pdf'                                        => ['bg' => 'bg-[#FEF2F2]', 'text' => 'text-[#B91C1C]'],
        in_array($ext, ['doc', 'docx'])                       => ['bg' => 'bg-[#EFF6FF]', 'text' => 'text-[#1E40AF]'],
        in_array($ext, ['xls', 'xlsx'])                       => ['bg' => 'bg-[#F0FDF4]', 'text' => 'text-[#15803D]'],
        default                                                => ['bg' => 'bg-[#FFF7E8]', 'text' => 'text-[#B45309]'],
    };

    $catLabel = $attachment->mediaCategory?->name ?? '—';
@endphp

<div class="rounded-[16px] border border-[#E2E6EA] bg-white p-4 flex flex-col gap-3 hover:border-[#FF6A00] transition">
    <div class="flex items-start gap-3">
        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $extColors['bg'] }} {{ $extColors['text'] }} font-bold text-xs uppercase">
            {{ strtoupper(substr($ext, 0, 4)) }}
        </span>
        <div class="min-w-0">
            <p class="font-semibold text-[#0F1B2D] text-sm break-all leading-snug">{{ $attachment->original_name }}</p>
            <p class="text-xs text-[#8D9BAD] mt-0.5">{{ number_format($attachment->file_size / 1024, 0) }} KB</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-1.5">
        @if ($catLabel !== '—')
            <span class="inline-flex items-center rounded-full bg-[#F0FDF4] px-2 py-0.5 text-xs font-medium text-[#16A34A] border border-[#BBF7D0]">
                {{ $catLabel }}
            </span>
        @endif
        @if ($folderName)
            <span class="inline-flex items-center rounded-full bg-[#EFF6FF] px-2 py-0.5 text-xs font-medium text-[#1D4ED8] border border-[#BFDBFE]">
                <i class="fa-solid fa-folder text-[9px] mr-1"></i>{{ $folderName }}
            </span>
        @endif
    </div>

    @if ($attachment->purpose)
        <p class="text-xs text-[#475467] -mt-1">{{ $attachment->purpose }}</p>
    @endif

    <div class="text-xs text-[#8D9BAD] space-y-0.5">
        <p><span class="font-medium text-[#475467]">{{ __('Site') }}:</span> {{ $attachment->site?->site_name ?? '—' }}</p>
        <p><span class="font-medium text-[#475467]">{{ __('Module') }}:</span> {{ $sourceLabel }}</p>
        <p>{{ $attachment->uploaded_at?->format('d M Y') }} · {{ $attachment->uploader?->name ?? __('System') }}</p>
    </div>

    @can('admin.attachments.download')
    <div class="flex items-center gap-2 mt-auto pt-2 border-t border-[#F1F5F9]">
        @if ($isPreviewable)
            <a href="{{ $downloadRoute }}?inline=1" target="_blank"
               class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-medium text-[#475467] hover:bg-[#F8FAFC]">
                <i class="fa-regular fa-eye"></i> {{ __('Preview') }}
            </a>
        @endif
        <a href="{{ $downloadRoute }}"
           class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-medium text-[#475467] hover:bg-[#F8FAFC]">
            <i class="fa-solid fa-download"></i> {{ __('Download') }}
        </a>
    </div>
    @endcan
</div>
