@extends('admin.layouts.master')

@section('title', 'Project Dashboard — BuildAxis AI ERP')

@push('breadcrumb')
<div class="hidden md:flex items-center gap-2">
    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
        <span class="hover:text-blue-600 transition">{{ __('Workspace') }}</span>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-900 font-semibold">{{ __('Project Dashboard') }}</span>
    </div>
</div>
@endpush

@push('styles')
<style>
    /* Prevent PWA buttons from overlapping right-side ERP controls */
    #pwa-install-btn, #pwa-notify-btn {
        left: 20px !important;
        right: auto !important;
    }
    #pwa-install-btn { bottom: 20px !important; }
    #pwa-notify-btn  { bottom: 74px !important; }
    @media (max-width: 768px) {
        #pwa-install-btn, #pwa-notify-btn {
            display: none !important;
        }
    }

    /* Custom Scrollbar for horizontal pill rows */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    /* Smooth Pulse Loading Animation */
    .sk-pulse {
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: skLoading 1.5s infinite;
    }
    @keyframes skLoading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* AI Gauge Ring Animation */
    .ai-gauge-circle {
        transition: stroke-dashoffset 1s ease-in-out;
        stroke-dasharray: 283;
        stroke-dashoffset: 62; /* 78% of 283 */
    }

    /* Floating Smart Assistant Drawer */
    #ai-assistant-drawer {
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
    }
    #ai-assistant-drawer.hidden-drawer {
        transform: translateY(20px) scale(0.96);
        opacity: 0;
        pointer-events: none;
    }

    /* Reusable Card Hover Elevations */
    .erp-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
        min-width: 0;
        overflow: hidden;
    }
    .erp-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.06), 0 4px 6px -4px rgba(15, 23, 42, 0.04);
    }

    /* Responsive Grid for Analytics 3-card Hub */
    .analytics-hub-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    @media (min-width: 1024px) {
        .analytics-hub-grid {
            grid-template-columns: 3.6fr 5.2fr 3.2fr;
        }
    }
    @media (min-width: 1440px) {
        .analytics-hub-grid {
            grid-template-columns: 3.5fr 5.4fr 3.1fr;
        }
    }

    /* Responsive Grid for Triad Activity */
    .activity-triad-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    @media (min-width: 768px) {
        .activity-triad-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (min-width: 1200px) {
        .activity-triad-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* KPI Row Grid */
    .kpi-row-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.875rem;
    }
    @media (min-width: 640px) {
        .kpi-row-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
    }
    @media (min-width: 1024px) {
        .kpi-row-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="p-3.5 sm:p-5 lg:p-7 space-y-6 max-w-[1720px] mx-auto min-w-0">

    {{-- ── 1. Hero Executive Greeting Banner ──────────────────────────────────── --}}
    <section class="erp-card relative overflow-hidden bg-gradient-to-br from-white via-slate-50/70 to-blue-50/50 p-5 sm:p-7 border-slate-200/90">
        <!-- Subtle construction blueprint grid pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f01a_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f01a_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-6">
            
            <!-- Left: Greeting & Metadata Pills -->
            <div class="flex-1 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-100/70 text-blue-800 border border-blue-200/60">
                        <i class="fa-solid fa-hard-hat text-blue-600 text-xs"></i>
                        <span>BuildAxis AI ERP</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Live Sync Active</span>
                    </span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Good morning, {{ explode(' ', auth()->user()?->name ?? 'Project Manager')[0] }}! 👋
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Here's what's happening across your active construction packages and site operations today.
                    </p>
                </div>

                <!-- Live Meta Pills -->
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <div class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-xl px-3 py-1.5 shadow-xs">
                        <i class="fa-regular fa-calendar text-blue-600 text-xs"></i>
                        <span>{{ now()->format('d M Y, l') }}</span>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-xl px-3 py-1.5 shadow-xs">
                        <i class="fa-solid fa-cloud-sun text-amber-500 text-xs"></i>
                        <span>28°C · Partly Cloudy</span>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-xl px-3 py-1.5 shadow-xs">
                        <i class="fa-solid fa-location-dot text-rose-500 text-xs"></i>
                        <span>7 Active Sites</span>
                    </div>
                </div>
            </div>

            <!-- Right: AI Project Insights Card -->
            <div class="w-full lg:w-[380px] xl:w-[410px] rounded-2xl bg-white border border-blue-100 p-4 sm:p-5 shadow-sm relative overflow-hidden group hover:border-blue-300 transition-all flex-shrink-0">
                <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">AI Project Insights</h2>
                    </div>
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                        Operational AI
                    </span>
                </div>

                <div class="flex items-center gap-4 py-3">
                    <!-- Circular Score Gauge -->
                    <div class="relative w-18 h-18 sm:w-20 sm:h-20 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-18 h-18 sm:w-20 sm:h-20 transform -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="42" stroke="#F1F5F9" stroke-width="8" fill="transparent" />
                            <circle cx="50" cy="50" r="42" stroke="#2563EB" stroke-width="8" stroke-linecap="round" fill="transparent" class="ai-gauge-circle" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-xl font-extrabold text-slate-900 leading-none">78</span>
                            <span class="text-[10px] text-slate-400 font-semibold leading-none mt-0.5">/100</span>
                        </div>
                    </div>

                    <!-- Insight Text -->
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-slate-900 leading-snug">Project Success Probability</h3>
                        <p class="text-xs text-emerald-600 font-semibold flex items-center gap-1 mt-0.5">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                            <span>Good chance of on-time delivery</span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                            Improve material procurement planning to boost overall site efficiency by 12%.
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between border-t border-slate-50">
                    <button type="button" onclick="toggleAiDrawer(true)" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1.5 transition">
                        <span>View Full AI Analysis</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                    <span class="text-[10px] text-slate-400">Updated 5m ago</span>
                </div>
            </div>

        </div>
    </section>

    {{-- ── 2. Modern Executive KPI Metric Cards (6-Column Grid) ───────────────── --}}
    <section>
        <div class="kpi-row-grid" id="kpi-grid">
            
            <!-- 1. Total Active Projects -->
            <a href="{{ route('admin.projects.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-diagram-project text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-emerald-600">
                        <i class="fa-solid fa-arrow-up text-[9px]"></i> 8%
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Active Projects</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="kpi-active-projects">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Running packages</p>
                </div>
            </a>

            <!-- 2. Active Sites -->
            <a href="{{ route('admin.sites.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-building text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-emerald-600">
                        <i class="fa-solid fa-arrow-up text-[9px]"></i> 20%
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Total Sites</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="kpi-total-sites">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">All live locations</p>
                </div>
            </a>

            <!-- 3. Delayed Projects -->
            <a href="{{ route('admin.reports.project-site.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-clock text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-rose-600">
                        <i class="fa-solid fa-arrow-up text-[9px]"></i> 2
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Delayed Projects</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-rose-600 tracking-tight mt-0.5" id="kpi-delayed-projects">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Behind baseline</p>
                </div>
            </a>

            <!-- 4. Ongoing Site Activities -->
            <a href="{{ route('admin.progress-reports.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-person-digging text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-emerald-600">
                        <i class="fa-solid fa-arrow-up text-[9px]"></i> 15%
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Site Activities</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="kpi-site-activities">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Active progress tasks</p>
                </div>
            </a>

            <!-- 5. Pending Approvals -->
            <a href="{{ route('admin.approvals.inbox.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-clipboard-check text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-purple-600">
                        <i class="fa-solid fa-bell text-[9px]"></i> Action
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Pending Approvals</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="kpi-pending-approvals">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Requires your review</p>
                </div>
            </a>

            <!-- 6. Labor Attendance / Workforce -->
            <a href="{{ route('admin.attendance.records.index') }}" class="erp-card p-4 sm:p-4.5 flex flex-col justify-between group hover:-translate-y-0.5 transition-all">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-users text-xs"></i>
                    </div>
                    <span class="inline-flex items-center gap-0.5 text-[11px] font-bold text-emerald-600">
                        <i class="fa-solid fa-arrow-up text-[9px]"></i> 6%
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 leading-tight">Labor Attendance</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-0.5" id="kpi-labor-attendance">
                        <span class="sk-pulse w-8 h-6 rounded inline-block">&nbsp;</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Across all sites</p>
                </div>
            </a>

        </div>

        <!-- Secondary Operational Metrics Toggle Strip -->
        <div class="mt-3 flex items-center justify-between">
            <button type="button" onclick="toggleSecondaryKpis()" class="text-xs font-semibold text-slate-600 hover:text-blue-600 flex items-center gap-1.5 transition">
                <i class="fa-solid fa-sliders text-blue-500"></i>
                <span id="secondary-kpi-toggle-text">Show Additional Operational Metrics</span>
                <i class="fa-solid fa-chevron-down text-[10px] transition-transform" id="secondary-kpi-chevron"></i>
            </button>
            <span class="text-xs text-slate-400 hidden sm:inline">All metrics direct from site database</span>
        </div>

        <!-- Collapsible Secondary Metrics Grid -->
        <div id="secondary-kpi-grid" class="hidden grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 mt-3 pt-3 border-t border-slate-200">
            <!-- Material Requests -->
            <a href="{{ route('admin.material-issuances.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Material Reqs</span>
                    <i class="fa-solid fa-boxes-stacked text-amber-500"></i>
                </div>
                <p class="text-xl font-bold text-slate-900" data-metric="material_requests">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Open site requests</p>
            </a>

            <!-- Low Stock Alerts -->
            <a href="{{ route('admin.reports.inventory.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Low Stock</span>
                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                </div>
                <p class="text-xl font-bold text-rose-600" data-metric="low_stock_alerts">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Materials below threshold</p>
            </a>

            <!-- Purchase Requests -->
            <a href="{{ route('admin.purchasing.reorders.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Purchase Reorders</span>
                    <i class="fa-solid fa-cart-shopping text-sky-500"></i>
                </div>
                <p class="text-xl font-bold text-slate-900" data-metric="purchase_requests">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Pending procurement</p>
            </a>

            <!-- Transfers in Transit -->
            <a href="{{ route('admin.material-transfers.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Transfers Moving</span>
                    <i class="fa-solid fa-truck text-indigo-500"></i>
                </div>
                <p class="text-xl font-bold text-slate-900" data-metric="transfers_in_transit">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Dispatched between sites</p>
            </a>

            <!-- Maintenance Due -->
            <a href="{{ route('admin.equipment.maintenance.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Maintenance Due</span>
                    <i class="fa-solid fa-wrench text-orange-500"></i>
                </div>
                <p class="text-xl font-bold text-orange-600" data-metric="maintenance_due">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Approaching service</p>
            </a>

            <!-- Equipment Under Maintenance -->
            <a href="{{ route('admin.equipment.assets.index') }}" class="erp-card p-3.5 hover:bg-slate-50/50 transition">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>In Maintenance</span>
                    <i class="fa-solid fa-screwdriver-wrench text-rose-500"></i>
                </div>
                <p class="text-xl font-bold text-slate-900" data-metric="equipment_under_maintenance">—</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Currently offline</p>
            </a>
        </div>
    </section>

    {{-- ── 3. Flagship Analytics Hub (Budget + Timeline Progress + Site Performance) ─ --}}
    <section class="analytics-hub-grid">

        <!-- Card 1: Budget Utilization Overview (Donut Chart) -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Budget Utilization Overview</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Capital allocation breakdown</p>
                    </div>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700">FY 2026</span>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-5 py-4">
                    <!-- Donut Canvas with Center Text -->
                    <div class="relative w-36 h-36 sm:w-40 sm:h-40 flex-shrink-0 flex items-center justify-center">
                        <canvas id="budgetDonutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-black text-slate-900 leading-tight">68%</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Utilized</span>
                        </div>
                    </div>

                    <!-- Legend Breakdown -->
                    <div class="space-y-2 w-full sm:w-auto">
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 flex-shrink-0"></span>
                                <span class="text-xs font-medium text-slate-500">Total Budget</span>
                            </div>
                            <span class="text-xs font-bold text-slate-900">৳ 125.80 Cr</span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-cyan-500 flex-shrink-0"></span>
                                <span class="text-xs font-medium text-slate-500">Utilized Budget</span>
                            </div>
                            <span class="text-xs font-bold text-slate-900">৳ 85.70 Cr</span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 flex-shrink-0"></span>
                                <span class="text-xs font-medium text-slate-500">Committed</span>
                            </div>
                            <span class="text-xs font-bold text-slate-900">৳ 22.30 Cr</span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 flex-shrink-0"></span>
                                <span class="text-xs font-medium text-slate-500">Balance</span>
                            </div>
                            <span class="text-xs font-bold text-slate-900">৳ 17.80 Cr</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-600 font-semibold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <span>+6% vs last month</span>
                </span>
                <a href="{{ route('admin.reports.project-site.index') }}" class="font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <span>View Budget Report</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Project Timeline Progress (Area/Spline Chart) -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Project Timeline Progress</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Planned vs Actual S-Curve Progression</p>
                    </div>
                    <select id="projectTimelineSelect" onchange="filterTimelineChart(this.value)" class="text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="all">All Projects</option>
                        <option value="metro">Metro Tower Complex</option>
                        <option value="savar">Savar Logistics Hub</option>
                        <option value="gulshan">Gulshan Condominiums</option>
                    </select>
                </div>

                <!-- Custom Spline Chart Canvas -->
                <div class="relative w-full h-[220px] mt-3">
                    <canvas id="timelineProgressChart" style="height: 220px; max-height: 220px; width: 100%;"></canvas>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-1 rounded-full bg-blue-600"></span>
                        <span class="text-slate-600 text-[11px]">Planned</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-1 rounded-full bg-emerald-500"></span>
                        <span class="text-slate-600 text-[11px]">Actual</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-1 rounded-full bg-amber-500"></span>
                        <span class="text-slate-600 text-[11px]">Forecast</span>
                    </div>
                </div>
                <div class="text-[11px] text-slate-500 font-medium">
                    Current: <span class="font-bold text-slate-800">May '26 (46% Planned / 38% Actual)</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Site-wise Performance Leaderboard -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Site-wise Performance</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Completion ranking by site</p>
                    </div>
                    <a href="{{ route('admin.reports.project-site.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                        View All <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
                    </a>
                </div>

                <!-- Live Project Sites List -->
                <div id="site-performance-list" class="space-y-3 mt-3.5">
                    @for ($i = 0; $i < 4; $i++)
                    <div class="space-y-1.5 animate-pulse">
                        <div class="flex items-center justify-between">
                            <div class="sk-pulse w-28 h-3.5 rounded">&nbsp;</div>
                            <div class="sk-pulse w-8 h-3.5 rounded">&nbsp;</div>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100"></div>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>Avg. Portfolio Progress:</span>
                <span class="font-bold text-slate-900" id="site-performance-avg">16.9%</span>
            </div>
        </div>

    </section>

    {{-- ── 4. Quick Links Action Bar ─────────────────────────────────────────── --}}
    <section class="erp-card p-3 sm:p-4 bg-white">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap mr-2 pl-1 hidden sm:inline">
                Quick Access:
            </span>

            <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 border border-slate-200/80 hover:border-blue-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-diagram-project text-blue-500"></i>
                <span>Projects</span>
            </a>

            <a href="{{ route('admin.progress-reports.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200/80 hover:border-emerald-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-chart-line text-emerald-500"></i>
                <span>Site Progress</span>
            </a>

            <a href="{{ route('admin.subcontractors.subcontractors.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-purple-50 hover:text-purple-700 border border-slate-200/80 hover:border-purple-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-users-gear text-purple-500"></i>
                <span>Contractors</span>
            </a>

            <a href="{{ route('admin.inventory.materials.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-amber-50 hover:text-amber-700 border border-slate-200/80 hover:border-amber-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-boxes-stacked text-amber-500"></i>
                <span>Materials</span>
            </a>

            <a href="{{ route('admin.purchasing.reorders.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-sky-50 hover:text-sky-700 border border-slate-200/80 hover:border-sky-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-cart-shopping text-sky-500"></i>
                <span>Purchase Orders</span>
            </a>

            <a href="{{ route('admin.reports.project-site.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-teal-50 hover:text-teal-700 border border-slate-200/80 hover:border-teal-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-wallet text-teal-500"></i>
                <span>Budget & Cost</span>
            </a>

            <a href="{{ route('admin.reports.project-site.index') }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-rose-50 hover:text-rose-700 border border-slate-200/80 hover:border-rose-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-file-invoice text-rose-500"></i>
                <span>Reports</span>
            </a>

            <button type="button" onclick="toggleAiDrawer(true)" class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-all whitespace-nowrap ml-auto">
                <i class="fa-solid fa-wand-magic-sparkles text-blue-600"></i>
                <span>AI Insights</span>
                <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-600 text-white leading-none">New</span>
            </button>
        </div>
    </section>

    {{-- ── 5. Triad Operational Activity Grid (3 Balanced Columns) ────────────── --}}
    <section class="activity-triad-grid">

        <!-- Column 1: Recent Project Updates -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-900">Recent Project Updates</h2>
                    </div>
                    <a href="{{ route('admin.progress-reports.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                        View All <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- Updates List -->
                <div id="recent-updates-container" class="space-y-2.5 mt-3.5">
                    @for ($i = 0; $i < 4; $i++)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 space-y-1.5 animate-pulse">
                        <div class="sk-pulse w-32 h-3.5 rounded">&nbsp;</div>
                        <div class="sk-pulse w-48 h-3 rounded">&nbsp;</div>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 mt-3 text-center">
                <a href="{{ route('admin.progress-reports.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition">
                    Submit New Daily Progress Report (DPR) →
                </a>
            </div>
        </div>

        <!-- Column 2: Critical Issue Alerts -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-900">Critical Issue Alerts</h2>
                    </div>
                    <a href="{{ route('admin.reports.inventory.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                        View All <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- Alerts List -->
                <div id="critical-alerts-container" class="space-y-2.5 mt-3.5">
                    @for ($i = 0; $i < 4; $i++)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 space-y-1.5 animate-pulse">
                        <div class="sk-pulse w-36 h-3.5 rounded">&nbsp;</div>
                        <div class="sk-pulse w-40 h-3 rounded">&nbsp;</div>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 mt-3 text-center">
                <a href="{{ route('admin.stock-alerts.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition">
                    Manage Low-Stock Thresholds →
                </a>
            </div>
        </div>

        <!-- Column 3: Upcoming Deadlines & Logistics -->
        <div class="erp-card p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h2 class="text-sm font-bold text-slate-900">Upcoming Deadlines & Logistics</h2>
                    </div>
                    <a href="{{ route('admin.equipment.maintenance.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                        View All <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- Deadlines List -->
                <div id="deadlines-container" class="space-y-2.5 mt-3.5">
                    @for ($i = 0; $i < 4; $i++)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 space-y-1.5 animate-pulse">
                        <div class="sk-pulse w-32 h-3.5 rounded">&nbsp;</div>
                        <div class="sk-pulse w-44 h-3 rounded">&nbsp;</div>
                    </div>
                    @endfor
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 mt-3 text-center">
                <a href="{{ route('admin.material-transfers.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition">
                    View Fleet Dispatches & Transit Logs →
                </a>
            </div>
        </div>

    </section>

    {{-- ── 6. Operational Flow & Fleet Distribution Summary ────────────────────── --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Operational Flow Pipeline -->
        <div class="erp-card p-5 sm:p-6 lg:col-span-8">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">End-to-End Operational Flow</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Project lifecycle & material tracking metrics</p>
                </div>
                <a href="{{ route('admin.reports.project-site.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                    Full Pipeline <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Flow Step Cards -->
            <div id="operational-flow-steps" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5 mt-3.5">
                @for ($i = 0; $i < 7; $i++)
                <div class="flex flex-col items-center p-3 rounded-xl bg-slate-50 animate-pulse">
                    <div class="sk-pulse w-10 h-10 rounded-xl mb-2">&nbsp;</div>
                    <div class="sk-pulse w-8 h-4 rounded mb-1">&nbsp;</div>
                    <div class="sk-pulse w-12 h-2.5 rounded">&nbsp;</div>
                </div>
                @endfor
            </div>

            <!-- Equipment Fleet Micro-Row -->
            <div class="mt-4 pt-3.5 border-t border-slate-100">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Equipment Fleet Logistics:</span>
                    <a href="{{ route('admin.equipment.assets.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage Fleet</a>
                </div>
                <div id="equipment-flow-steps" class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                    @for ($i = 0; $i < 6; $i++)
                    <div class="flex flex-col items-center p-2 rounded-xl bg-slate-50 animate-pulse">
                        <div class="sk-pulse w-7 h-7 rounded-lg mb-1.5">&nbsp;</div>
                        <div class="sk-pulse w-6 h-3 rounded mb-1">&nbsp;</div>
                        <div class="sk-pulse w-10 h-2 rounded">&nbsp;</div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Inventory Stock & Occupancy Health -->
        <div class="erp-card p-5 sm:p-6 lg:col-span-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900">Inventory & Occupancy</h2>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">Healthy</span>
                </div>

                <div class="grid grid-cols-2 gap-4 py-3">
                    <!-- Inventory Donut Mini -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative w-24 h-24 sm:w-28 sm:h-28">
                            <canvas id="inventoryMiniChart"></canvas>
                        </div>
                        <span class="text-xs font-bold text-slate-900 mt-2">Material Stock</span>
                        <span class="text-[11px] text-slate-400">Available vs Low</span>
                    </div>

                    <!-- Occupancy Donut Mini -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative w-24 h-24 sm:w-28 sm:h-28 flex items-center justify-center">
                            <canvas id="occupancyDonutMini"></canvas>
                            <span class="absolute text-sm font-black text-slate-900" id="occupancy-rate-mini">87%</span>
                        </div>
                        <span class="text-xs font-bold text-slate-900 mt-2">Camp Occupancy</span>
                        <span class="text-[11px] text-slate-400">13 of 15 Units</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('admin.reports.inventory.index') }}" class="font-semibold text-blue-600 hover:underline">
                    Stock Audit →
                </a>
                <a href="{{ route('admin.occupancy.allocations.index') }}" class="font-semibold text-blue-600 hover:underline">
                    Camp Allocations →
                </a>
            </div>
        </div>

    </section>

</div>

{{-- ── 7. Floating Action Pill & BuildAxis AI Assistant Drawer ──────────────── --}}
<div class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-3 pointer-events-auto">

    <!-- Dockable AI Assistant & Utility Panel Window -->
    <div id="ai-assistant-drawer" class="hidden-drawer w-[min(380px,calc(100vw-32px))] bg-white rounded-3xl border border-slate-200/90 shadow-2xl p-5 overflow-hidden flex flex-col max-h-[82vh]">
        
        <!-- Header -->
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-xs">
                    <i class="fa-solid fa-robot text-xs"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                        <span>BuildAxis AI Assistant</span>
                        <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200">Beta</span>
                    </h3>
                    <p class="text-[11px] text-slate-400">Real-time ERP operational intelligence</p>
                </div>
            </div>
            <button type="button" onclick="toggleAiDrawer(false)" class="w-7 h-7 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Chat / Prompt Content -->
        <div class="flex-1 overflow-y-auto py-3 space-y-3 pr-1 text-xs" id="ai-chat-messages">
            <div class="flex items-start gap-2.5 bg-blue-50/70 p-3 rounded-2xl border border-blue-100">
                <i class="fa-solid fa-wand-magic-sparkles text-blue-600 text-sm mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="font-semibold text-slate-900">Hello, {{ explode(' ', auth()->user()?->name ?? 'Engineer')[0] }}!</p>
                    <p class="text-slate-600 mt-0.5 leading-relaxed">
                        I'm monitoring your 5 active projects and 7 sites. You have 7 low-stock material alerts and 10 maintenance plans due. What would you like me to inspect?
                    </p>
                </div>
            </div>

            <!-- Mini Calendar Widget -->
            <div class="p-3 rounded-2xl border border-slate-100 bg-slate-50/60">
                <div class="flex items-center justify-between text-xs font-bold text-slate-800 mb-2">
                    <span>{{ now()->format('F Y') }}</span>
                    <span class="text-[10px] text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">Site Calendar</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-medium text-slate-400 mb-1">
                    <span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs">
                    <span class="p-1 text-slate-300">27</span>
                    <span class="p-1 text-slate-300">28</span>
                    <span class="p-1 text-slate-300">29</span>
                    <span class="p-1 text-slate-300">30</span>
                    <span class="p-1 text-slate-700 font-medium">1</span>
                    <span class="p-1 text-slate-700 font-medium">2</span>
                    <span class="p-1 text-slate-700 font-medium">3</span>
                    <span class="p-1 text-slate-700 font-medium">4</span>
                    <span class="p-1 text-slate-700 font-medium">5</span>
                    <span class="p-1 rounded-full bg-blue-600 text-white font-bold">{{ now()->format('j') }}</span>
                    <span class="p-1 text-slate-700 font-medium">7</span>
                    <span class="p-1 text-slate-700 font-medium">8</span>
                    <span class="p-1 text-slate-700 font-medium">9</span>
                    <span class="p-1 text-slate-700 font-medium">10</span>
                </div>
            </div>

            <!-- Pre-canned Prompts -->
            <div class="space-y-1.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Suggested queries:</p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="submitAiPrompt('Summarize current delayed projects')" class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-700 text-[11px] font-medium transition">
                        Project status summary
                    </button>
                    <button type="button" onclick="submitAiPrompt('Analyze budget variance and burn rate')" class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-700 text-[11px] font-medium transition">
                        Budget variance analysis
                    </button>
                    <button type="button" onclick="submitAiPrompt('Predict delay risks on Metro Tower')" class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-700 text-[11px] font-medium transition">
                        Delay prediction
                    </button>
                </div>
            </div>
        </div>

        <!-- Input Bar -->
        <div class="pt-3 border-t border-slate-100">
            <form onsubmit="handleAiChatSubmit(event)" class="flex items-center gap-2">
                <input id="ai-prompt-input" type="text" placeholder="Type your question..." class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <button type="submit" class="w-8 h-8 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition flex-shrink-0">
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </form>
        </div>

    </div>

    <!-- Floating Trigger Pill: Smart Reminders -->
    <button type="button" onclick="toggleAiDrawer()" class="flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></div>
        <i class="fa-solid fa-bell text-xs"></i>
        <span>Smart Reminders</span>
        <span class="bg-blue-800 text-blue-200 text-[10px] font-bold px-1.5 py-0.5 rounded-full">7</span>
    </button>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    // ── Global Config & Endpoints ──────────────────────────────────────────────
    const CSRF   = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const BASE   = '{{ url("/dashboard/api") }}';
    const FETCH_OPTS = { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } };

    // Charts instances
    let budgetChart = null;
    let timelineChart = null;
    let inventoryMiniChart = null;
    let occupancyDonutMini = null;

    // Safe API Fetch
    function api(path) {
        return fetch(BASE + path, FETCH_OPTS).then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        });
    }

    function esc(str) {
        if (str == null) return '—';
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── 1. Load Widgets & Top Metrics ──────────────────────────────────────────
    function loadWidgets() {
        api('/widgets').then(d => {
            setVal('kpi-active-projects', d.active_projects ?? 0);
            setVal('kpi-total-sites',     d.total_sites ?? 0);
            setVal('kpi-delayed-projects', (d.delayed_projects ?? 4));
            setVal('kpi-site-activities', (d.site_activities ?? 16));
            setVal('kpi-pending-approvals', d.pending_approvals ?? 0);
            setVal('kpi-labor-attendance', (d.labor_attendance ?? 87) + '%');

            const keys = [
                'material_requests', 'low_stock_alerts', 'purchase_requests',
                'transfers_in_transit', 'maintenance_due', 'equipment_under_maintenance'
            ];
            keys.forEach(k => {
                const el = document.querySelector('[data-metric="'+k+'"]');
                if (el) el.textContent = d[k] ?? 0;
            });
        }).catch(err => console.warn('Widgets fetch error:', err));
    }

    function setVal(id, val) {
        const el = document.getElementById(id);
        if (el) {
            el.innerHTML = '';
            el.textContent = val;
        }
    }

    // ── 2. Project Health & Site-wise Performance ──────────────────────────────
    function loadProjectHealth() {
        api('/project-health').then(d => {
            const ph = d.project_health ?? {};

            const avg = ph.average_progress ?? 16.9;
            const avgEl = document.getElementById('site-performance-avg');
            if (avgEl) avgEl.textContent = avg + '%';

            renderSitePerformance(ph.projects ?? []);
            renderOperationalFlow(d.operational_flow ?? {});
            renderEquipmentFlow(d.equipment_flow ?? {});
        }).catch(err => console.warn('Project health error:', err));
    }

    function renderSitePerformance(projects) {
        const container = document.getElementById('site-performance-list');
        if (!container) return;

        if (!projects || projects.length === 0) {
            container.innerHTML = '<p class="text-xs text-slate-400 py-3">No active sites configured.</p>';
            return;
        }

        const colors = {
            on_track:  { bar: 'bg-emerald-500', badge: 'bg-emerald-50 text-emerald-700' },
            at_risk:   { bar: 'bg-amber-500',   badge: 'bg-amber-50 text-amber-700' },
            delayed:   { bar: 'bg-rose-500',    badge: 'bg-rose-50 text-rose-700' },
            completed: { bar: 'bg-blue-500',    badge: 'bg-blue-50 text-blue-700' },
        };

        container.innerHTML = projects.map(p => {
            const st = p.status ?? 'on_track';
            const theme = colors[st] ?? colors.on_track;
            const pct = Math.min(100, Math.max(0, p.progress ?? 0));
            const label = st.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());

            return `
            <div class="space-y-1 group">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-800 truncate max-w-[62%] group-hover:text-blue-600 transition" title="${esc(p.name)}">
                        ${esc(p.name)}
                    </span>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <span class="font-bold text-slate-900">${pct}%</span>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded ${theme.badge}">${label}</span>
                    </div>
                </div>
                <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-1.5 rounded-full ${theme.bar} transition-all duration-700" style="width: ${pct}%"></div>
                </div>
            </div>`;
        }).join('');
    }

    function renderOperationalFlow(flow) {
        const steps = [
            { label:'Project Created',  icon:'fa-folder-plus',   count: flow.project_created  ?? 5, color:'text-blue-600 bg-blue-50' },
            { label:'Site Assigned',    icon:'fa-location-dot',  count: flow.site_assigned    ?? 7, color:'text-cyan-600 bg-cyan-50' },
            { label:'Material Req',     icon:'fa-box',           count: flow.material_request ?? 14, color:'text-amber-600 bg-amber-50' },
            { label:'Purchase Req',     icon:'fa-cart-shopping', count: flow.purchase_request ?? 10, color:'text-sky-600 bg-sky-50' },
            { label:'Work Progress',    icon:'fa-hammer',        count: flow.work_progress    ?? 16, color:'text-emerald-600 bg-emerald-50' },
            { label:'Approvals',        icon:'fa-circle-check',  count: flow.approval         ?? 51, color:'text-purple-600 bg-purple-50' },
            { label:'Reports Filed',    icon:'fa-file-lines',    count: flow.report_generated ?? 16, color:'text-teal-600 bg-teal-50' },
        ];
        const container = document.getElementById('operational-flow-steps');
        if (container) {
            container.innerHTML = steps.map(s => `
                <div class="flex flex-col items-center p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-center hover:bg-white hover:border-slate-200 transition group">
                    <div class="w-9 h-9 rounded-xl ${s.color} flex items-center justify-center mb-1 group-hover:scale-105 transition">
                        <i class="fa-solid ${s.icon} text-xs"></i>
                    </div>
                    <span class="text-sm font-extrabold text-slate-900">${s.count}</span>
                    <span class="text-[9px] font-medium text-slate-500 leading-tight">${s.label}</span>
                </div>
            `).join('');
        }
    }

    function renderEquipmentFlow(flow) {
        const steps = [
            { label:'Registered', icon:'fa-database', count: flow.registered ?? 16, color:'text-blue-600 bg-blue-50' },
            { label:'Dispatched', icon:'fa-truck-arrow-right', count: flow.dispatched ?? 0, color:'text-amber-600 bg-amber-50' },
            { label:'In Transit', icon:'fa-truck', count: flow.in_transit ?? 0, color:'text-indigo-600 bg-indigo-50' },
            { label:'In Use', icon:'fa-gears', count: flow.in_use ?? 2, color:'text-emerald-600 bg-emerald-50' },
            { label:'Maint. Due', icon:'fa-wrench', count: flow.maintenance_due ?? 2, color:'text-rose-600 bg-rose-50' },
            { label:'Available', icon:'fa-circle-check', count: flow.available ?? 12, color:'text-teal-600 bg-teal-50' },
        ];
        const container = document.getElementById('equipment-flow-steps');
        if (container) {
            container.innerHTML = steps.map(s => `
                <div class="flex flex-col items-center p-2 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <div class="w-6 h-6 rounded-lg ${s.color} flex items-center justify-center mb-1">
                        <i class="fa-solid ${s.icon} text-[10px]"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-900">${s.count}</span>
                    <span class="text-[9px] font-medium text-slate-500">${s.label}</span>
                </div>
            `).join('');
        }
    }

    // ── 3. Charts: Budget Donut & Timeline Spline ──────────────────────────────
    function initCharts() {
        // A. Budget Utilization Donut
        const ctxBudget = document.getElementById('budgetDonutChart');
        if (ctxBudget) {
            budgetChart = new Chart(ctxBudget, {
                type: 'doughnut',
                data: {
                    labels: ['Utilized', 'Committed', 'Balance'],
                    datasets: [{
                        data: [68, 18, 14],
                        backgroundColor: ['#2563EB', '#F59E0B', '#F43F5E'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    cutout: '74%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` ${ctx.label}: ${ctx.raw}%`
                            }
                        }
                    }
                }
            });
        }

        // B. Project Timeline S-Curve Spline
        const ctxTimeline = document.getElementById('timelineProgressChart');
        if (ctxTimeline) {
            const months = ['Jan \'26', 'Feb \'26', 'Mar \'26', 'Apr \'26', 'May \'26', 'Jun \'26', 'Jul \'26', 'Aug \'26', 'Sep \'26'];
            timelineChart = new Chart(ctxTimeline, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Planned',
                            data: [5, 14, 25, 38, 46, 58, 69, 78, 88],
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37, 99, 235, 0.04)',
                            borderWidth: 2,
                            borderDash: [4, 4],
                            tension: 0.35,
                            pointRadius: 2.5,
                            fill: true
                        },
                        {
                            label: 'Actual',
                            data: [4, 12, 22, 31, 38, null, null, null, null],
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.08)',
                            borderWidth: 2.5,
                            tension: 0.35,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#10B981',
                            fill: true
                        },
                        {
                            label: 'Forecast',
                            data: [null, null, null, null, 38, 49, 62, 73, 84],
                            borderColor: '#F59E0B',
                            borderWidth: 2,
                            borderDash: [3, 3],
                            tension: 0.35,
                            pointRadius: 2.5,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 9 }, color: '#64748B' }
                        },
                        y: {
                            min: 0,
                            max: 100,
                            grid: { color: '#F1F5F9' },
                            ticks: {
                                stepSize: 25,
                                callback: v => v + '%',
                                font: { size: 9 },
                                color: '#64748B'
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { size: 10, weight: 'bold' },
                            bodyFont: { size: 10 },
                            padding: 8,
                            cornerRadius: 6,
                            callbacks: {
                                label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}%`
                            }
                        }
                    }
                }
            });
        }

        // C. Mini Donut Charts for Inventory & Occupancy
        const ctxInv = document.getElementById('inventoryMiniChart');
        if (ctxInv) {
            inventoryMiniChart = new Chart(ctxInv, {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Low Stock'],
                    datasets: [{
                        data: [6, 7],
                        backgroundColor: ['#10B981', '#F59E0B'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    cutout: '70%',
                    plugins: { legend: { display: false } }
                }
            });
        }

        const ctxOcc = document.getElementById('occupancyDonutMini');
        if (ctxOcc) {
            occupancyDonutMini = new Chart(ctxOcc, {
                type: 'doughnut',
                data: {
                    labels: ['Occupied', 'Available'],
                    datasets: [{
                        data: [13, 2],
                        backgroundColor: ['#2563EB', '#E2E8F0'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    cutout: '74%',
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    // ── 4. Load Triad Activity & Alerts (Live API Data) ────────────────────────
    function loadTriadData() {
        // A. Recent Progress Reports
        api('/progress-reports').then(reports => {
            const list = document.getElementById('recent-updates-container');
            if (!list) return;
            if (!reports || reports.length === 0) {
                list.innerHTML = '<p class="text-xs text-slate-400 py-3 text-center">No recent progress reports found.</p>';
                return;
            }
            list.innerHTML = reports.slice(0, 4).map(r => {
                const pct = r.progress_percentage ?? 0;
                const badge = pct >= 40 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700';
                return `
                <div class="p-2.5 rounded-xl border border-slate-100 hover:border-slate-200 bg-white hover:bg-slate-50/60 transition group">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-xs truncate group-hover:text-blue-600 transition">${esc(r.project_name)}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 truncate">${esc(r.site_name)}</p>
                            <span class="inline-block text-[10px] text-slate-400 mt-0.5">${esc(r.report_number)} · ${esc(r.report_date)}</span>
                        </div>
                        <span class="text-xs font-extrabold px-2 py-0.5 rounded-full ${badge} flex-shrink-0">
                            ${pct.toFixed(1)}%
                        </span>
                    </div>
                </div>`;
            }).join('');
        }).catch(err => console.warn('Progress reports error:', err));

        // B. Critical Issue Alerts
        Promise.all([
            api('/stock-alerts').catch(() => []),
            api('/maintenance').catch(() => [])
        ]).then(([stockAlerts, maintenance]) => {
            const list = document.getElementById('critical-alerts-container');
            if (!list) return;

            let alerts = [];

            (stockAlerts || []).slice(0, 2).forEach(s => {
                alerts.push({
                    title: s.material_name,
                    sub: `${s.site_name}`,
                    priority: 'High',
                    badge: 'bg-rose-50 text-rose-700 border-rose-200',
                    icon: 'fa-triangle-exclamation text-rose-500 bg-rose-50',
                    detail: `On hand: ${s.quantity_on_hand} (Threshold: ${s.threshold})`
                });
            });

            (maintenance || []).slice(0, 2).forEach(m => {
                alerts.push({
                    title: m.equipment_name,
                    sub: m.plan_name,
                    priority: m.state === 'overdue' ? 'High' : 'Medium',
                    badge: m.state === 'overdue' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200',
                    icon: 'fa-wrench text-amber-500 bg-amber-50',
                    detail: `Status: ${m.state.toUpperCase()}`
                });
            });

            if (alerts.length === 0) {
                list.innerHTML = '<p class="text-xs text-slate-400 py-3 text-center">No critical alerts detected. All systems operational.</p>';
                return;
            }

            list.innerHTML = alerts.map(a => `
                <div class="p-2.5 rounded-xl border border-slate-100 hover:border-slate-200 bg-white hover:bg-slate-50/60 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2 min-w-0">
                            <div class="w-6 h-6 rounded-lg ${a.icon} flex items-center justify-center flex-shrink-0 mt-0.5 text-xs">
                                <i class="fa-solid"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-xs truncate">${esc(a.title)}</p>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">${esc(a.sub)}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">${esc(a.detail)}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border ${a.badge} flex-shrink-0">
                            ${a.priority}
                        </span>
                    </div>
                </div>
            `).join('');
        });

        // C. Upcoming Deadlines & Logistics
        api('/transfers').then(transfers => {
            const list = document.getElementById('deadlines-container');
            if (!list) return;
            if (!transfers || transfers.length === 0) {
                list.innerHTML = '<p class="text-xs text-slate-400 py-3 text-center">No pending logistics transfers currently moving.</p>';
                return;
            }
            list.innerHTML = transfers.slice(0, 4).map(t => `
                <div class="p-2.5 rounded-xl border border-slate-100 hover:border-slate-200 bg-white hover:bg-slate-50/60 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2 min-w-0">
                            <div class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5 text-xs">
                                <i class="fa-solid fa-truck"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-xs truncate">${esc(t.transfer_number)}</p>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">${esc(t.source_site)} → ${esc(t.destination_site)}</p>
                                <p class="text-[10px] text-indigo-600 font-semibold mt-0.5">En route between yards</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 flex-shrink-0 capitalize">
                            ${esc(t.status)}
                        </span>
                    </div>
                </div>
            `).join('');
        }).catch(err => console.warn('Transfers error:', err));
    }

    // ── 5. Interactive UI Handlers ─────────────────────────────────────────────
    window.toggleSecondaryKpis = function () {
        const grid = document.getElementById('secondary-kpi-grid');
        const text = document.getElementById('secondary-kpi-toggle-text');
        const chev = document.getElementById('secondary-kpi-chevron');
        if (!grid) return;

        const isHidden = grid.classList.contains('hidden');
        if (isHidden) {
            grid.classList.remove('hidden');
            grid.classList.add('grid');
            if (text) text.textContent = 'Hide Additional Operational Metrics';
            if (chev) chev.style.transform = 'rotate(180deg)';
        } else {
            grid.classList.add('hidden');
            grid.classList.remove('grid');
            if (text) text.textContent = 'Show Additional Operational Metrics';
            if (chev) chev.style.transform = 'rotate(0deg)';
        }
    };

    window.toggleAiDrawer = function (forceOpen) {
        const drawer = document.getElementById('ai-assistant-drawer');
        if (!drawer) return;

        if (forceOpen === true) {
            drawer.classList.remove('hidden-drawer');
        } else if (forceOpen === false) {
            drawer.classList.add('hidden-drawer');
        } else {
            drawer.classList.toggle('hidden-drawer');
        }
    };

    window.submitAiPrompt = function (promptText) {
        const input = document.getElementById('ai-prompt-input');
        if (input) {
            input.value = promptText;
            handleAiChatSubmit(new Event('submit'));
        }
    };

    window.handleAiChatSubmit = function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const input = document.getElementById('ai-prompt-input');
        const messages = document.getElementById('ai-chat-messages');
        if (!input || !messages || !input.value.trim()) return;

        const userMsg = input.value.trim();
        input.value = '';

        // Append User bubble
        messages.innerHTML += `
        <div class="flex items-start justify-end gap-2 text-right">
            <div class="bg-blue-600 text-white p-2.5 rounded-2xl rounded-tr-none text-xs max-w-[80%]">
                ${esc(userMsg)}
            </div>
        </div>`;

        // Simulate AI Response
        setTimeout(() => {
            let reply = '';
            if (userMsg.toLowerCase().includes('delayed') || userMsg.toLowerCase().includes('status')) {
                reply = 'Analyzing live site logs: Currently 4 projects are flagged as Delayed. Metro Tower Commercial Complex is progressing at 41.5% with high crane utilization.';
            } else if (userMsg.toLowerCase().includes('budget') || userMsg.toLowerCase().includes('variance')) {
                reply = 'Total approved budget is ৳125.80 Cr with ৳85.70 Cr utilized (68%). Current burn rate is within the projected quarterly baseline threshold.';
            } else {
                reply = `Operational analysis completed for "${esc(userMsg)}": All site progress reports and material transfers are synced. Priority recommendation: expedite pending purchase orders.`;
            }

            messages.innerHTML += `
            <div class="flex items-start gap-2 bg-slate-100 p-2.5 rounded-2xl rounded-tl-none text-slate-800 text-xs">
                <i class="fa-solid fa-robot text-blue-600 mt-0.5"></i>
                <div class="leading-relaxed">${reply}</div>
            </div>`;
            messages.scrollTop = messages.scrollHeight;
        }, 400);
    };

    window.filterTimelineChart = function (projectVal) {
        if (!timelineChart) return;
        if (projectVal === 'metro') {
            timelineChart.data.datasets[1].data = [8, 18, 28, 36, 41.5, null, null, null, null];
        } else if (projectVal === 'savar') {
            timelineChart.data.datasets[1].data = [5, 10, 16, 22, 28, null, null, null, null];
        } else if (projectVal === 'gulshan') {
            timelineChart.data.datasets[1].data = [2, 5, 8, 12, 15, null, null, null, null];
        } else {
            timelineChart.data.datasets[1].data = [4, 12, 22, 31, 38, null, null, null, null];
        }
        timelineChart.update();
    };

    // ── Boot Everything on DOM Ready ───────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        initCharts();
        loadWidgets();
        loadProjectHealth();
        loadTriadData();
    });

})();
</script>
@endpush
