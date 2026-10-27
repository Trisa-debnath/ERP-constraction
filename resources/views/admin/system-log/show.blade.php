@extends('admin.layouts.master')
@section('title', __('System Log Detail'))
@push('breadcrumb')
    <x-breadcrumb :items="[['label' => 'System Logs', 'url' => route('admin.system-log.index')]]" current="Log Detail" />
@endpush

@section('content')
<div class="page__body p-4 lg:p-6">

    {{-- Header --}}
    <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">Log #{{ $log->id }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ $log->created_at?->format('d M Y, H:i:s') }}</p>
        </div>
        <a href="{{ route('admin.system-log.index') }}"
            class="inline-flex items-center bg-[#FF6A00] text-white font-medium h-10 lg:h-12 px-6 rounded-full border border-[#FF6A00] hover:bg-transparent hover:text-[#FF6A00] transition-colors duration-300 whitespace-nowrap">
            <i class="fa fa-arrow-left mr-2"></i> {{ __('Back') }}
        </a>
    </div>

    <div class="grid grid-cols-12 gap-6">

        {{-- Main info --}}
        <div class="col-span-12 lg:col-span-8 space-y-6">

            {{-- Request info --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-[13px] font-bold text-[#8D9BAD] uppercase tracking-wider mb-4">{{ __('Request') }}</h3>
                <div class="space-y-3">
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('Method') }}</span>
                        @php
                            $colors = ['POST'=>'bg-[#D1FAE5] text-[#065F46]','PUT'=>'bg-[#DBEAFE] text-[#1E40AF]','PATCH'=>'bg-[#EDE9FE] text-[#5B21B6]','DELETE'=>'bg-[#FEE2E2] text-[#991B1B]'];
                            $cls = $colors[$log->method] ?? 'bg-[#F1F3F5] text-[#374151]';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $cls }}">{{ $log->method }}</span>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('URL') }}</span>
                        <span class="text-[13px] text-[#0D1828] break-all">{{ $log->url }}</span>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('Route') }}</span>
                        <span class="text-[13px] font-mono text-[#0D1828]">{{ $log->route_name ?? __('—') }}</span>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('Action') }}</span>
                        <span class="text-[13px] text-[#0D1828]">{{ $log->action }}</span>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('Referer') }}</span>
                        <span class="text-[13px] text-[#0D1828] break-all">{{ $log->referer ?? __('—') }}</span>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="text-[12px] font-bold text-[#8D9BAD] w-28 shrink-0 pt-0.5">{{ __('Response') }}</span>
                        @php
                            $code = $log->response_status;
                            if ($code >= 200 && $code < 300)     { $sc = 'bg-[#D1FAE5] text-[#065F46]'; }
                            elseif ($code >= 300 && $code < 400) { $sc = 'bg-[#DBEAFE] text-[#1E40AF]'; }
                            elseif ($code >= 400 && $code < 500) { $sc = 'bg-[#FEF3C7] text-[#92400E]'; }
                            else                                  { $sc = 'bg-[#FEE2E2] text-[#991B1B]'; }
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $sc }}">{{ $code }}</span>
                    </div>
                </div>
            </div>

            {{-- Payload --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-[13px] font-bold text-[#8D9BAD] uppercase tracking-wider mb-4">{{ __('Request Payload') }}</h3>
                @if($log->request_payload)
                <pre class="bg-[#F8F9FA] rounded-xl p-4 text-[12px] font-mono text-[#0D1828] overflow-x-auto whitespace-pre-wrap">{{ json_encode($log->request_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                <p class="text-[13px] text-[#8D9BAD] italic">{{ __('No payload captured.') }}</p>
                @endif
            </div>
        </div>

        {{-- Sidebar info --}}
        <div class="col-span-12 lg:col-span-4 space-y-6">

            {{-- User --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-[13px] font-bold text-[#8D9BAD] uppercase tracking-wider mb-4">{{ __('User') }}</h3>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#F1F3F5] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-user text-[#8D9BAD]"></i>
                    </div>
                    <div>
                        <p class="text-[14px] font-bold text-[#0D1828]">{{ $log->user?->name ?? __('System / Guest') }}</p>
                        <p class="text-[12px] text-[#8D9BAD]">{{ $log->user?->email ?? __('—') }}</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-[#8D9BAD] font-medium">{{ __('User Type') }}</span>
                        <span class="font-semibold text-[#0D1828]">{{ ucfirst($log->user_type ?? '—') }}</span>
                    </div>
                    <div class="flex justify-between text-[12px]">
                        <span class="text-[#8D9BAD] font-medium">{{ __('User ID') }}</span>
                        <span class="font-semibold text-[#0D1828]">{{ $log->user_id ?? __('—') }}</span>
                    </div>
                </div>
            </div>

            {{-- Network --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-[13px] font-bold text-[#8D9BAD] uppercase tracking-wider mb-4">{{ __('Network') }}</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-[11px] font-bold text-[#8D9BAD] uppercase mb-1">{{ __('IP Address') }}</p>
                        <p class="text-[13px] font-mono font-semibold text-[#0D1828]">{{ $log->ip ?? __('—') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-[#8D9BAD] uppercase mb-1">{{ __('Session ID') }}</p>
                        <p class="text-[12px] font-mono text-[#0D1828] break-all">{{ $log->session_id ?? __('—') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-[#8D9BAD] uppercase mb-1">{{ __('User Agent') }}</p>
                        <p class="text-[12px] text-[#0D1828] break-all leading-relaxed">{{ $log->user_agent ?? __('—') }}</p>
                    </div>
                </div>
            </div>

            {{-- Timestamp --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h3 class="text-[13px] font-bold text-[#8D9BAD] uppercase tracking-wider mb-4">{{ __('Timestamp') }}</h3>
                <p class="text-[14px] font-semibold text-[#0D1828]">{{ $log->created_at?->format('d M Y') }}</p>
                <p class="text-[13px] text-[#8D9BAD]">{{ $log->created_at?->format('H:i:s') }}</p>
                <p class="text-[12px] text-[#8D9BAD] mt-1">{{ $log->created_at?->diffForHumans() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
