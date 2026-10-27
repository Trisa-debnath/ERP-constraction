@extends('admin.layouts.master')

@section('title', 'Dashboard')

@push('breadcrumb')
<div class="hidden md:block">
    <h1 class="text-base font-bold text-[#0D1828] leading-tight">{{ __('Dashboard') }}</h1>
    <p class="text-xs text-[#8D9BAD] leading-tight mt-0.5">{{ __('Construction ERP Operational Overview') }}</p>
</div>
@endpush

@push('styles')
<style>
    .kpi-scroll::-webkit-scrollbar          { height: 4px; }
    .kpi-scroll::-webkit-scrollbar-track    { background: #f1f5f9; border-radius: 4px; }
    .kpi-scroll::-webkit-scrollbar-thumb    { background: #e2e8f0; border-radius: 4px; }
    .chart-container                        { position: relative; height: 220px; }
    .sk { background: #e2e8f0; border-radius: 6px; display: inline-block; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }
    .animate-pulse { animation: pulse 1.8s ease-in-out infinite; }
    .section-error { display:none; }
</style>
@endpush

@section('content')
<div class="page__body p-4 lg:p-6 bg-slate-50 min-h-screen">

    {{-- ── Date Bar ──────────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Dashboard</h1>
            <p class="text-sm text-slate-500">Construction ERP Operational Overview</p>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-500 bg-white border border-slate-200 rounded-xl px-4 py-2 shadow-sm">
            <i class="fa-regular fa-calendar text-orange-500"></i>
            <span>{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    {{-- ── KPI Cards ──────────────────────────────────────────────────────────── --}}
    <div class="mb-6">
        <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4" id="kpi-grid">

            <a href="{{ route('admin.sites.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Sites</p>
                    <div class="w-9 h-9 rounded-xl bg-orange-50 flex items-center justify-center">
                        <i class="fa-solid fa-building text-orange-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="total_sites" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">All Locations</p>
            </a>

            <a href="{{ route('admin.projects.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Active Projects</p>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                        <i class="fa-solid fa-diagram-project text-blue-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="active_projects" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Running Projects</p>
            </a>

            <a href="{{ route('admin.employees.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Employees</p>
                    <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center">
                        <i class="fa-solid fa-users text-green-600 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="total_employees" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">All Employees</p>
            </a>

            <a href="{{ route('admin.attendance.records.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Today's Attend.</p>
                    <div class="w-9 h-9 rounded-xl bg-teal-50 flex items-center justify-center">
                        <i class="fa-solid fa-user-check text-teal-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="todays_attendance" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Present Today</p>
            </a>

            <a href="{{ route('admin.approvals.inbox.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pending Approvals</p>
                    <div class="w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center">
                        <i class="fa-solid fa-clipboard-check text-purple-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="pending_approvals" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Requests</p>
            </a>

            <a href="{{ route('admin.material-issuances.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Material Requests</p>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center">
                        <i class="fa-solid fa-boxes-stacked text-amber-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="material_requests" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Open Requests</p>
            </a>

            <a href="{{ route('admin.reports.inventory.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Low Stock Alerts</p>
                    <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center">
                        <i class="fa-solid fa-triangle-exclamation text-red-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-red-600"><span data-metric="low_stock_alerts" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Materials</p>
            </a>

            <a href="{{ route('admin.purchasing.reorders.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Purchase Requests</p>
                    <div class="w-9 h-9 rounded-xl bg-sky-50 flex items-center justify-center">
                        <i class="fa-solid fa-cart-shopping text-sky-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="purchase_requests" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Open Requests</p>
            </a>

            <a href="{{ route('admin.material-transfers.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Transfers In Transit</p>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center">
                        <i class="fa-solid fa-truck text-indigo-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="transfers_in_transit" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">In Transit</p>
            </a>

            <a href="{{ route('admin.equipment.maintenance.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Maintenance Due</p>
                    <div class="w-9 h-9 rounded-xl bg-orange-50 flex items-center justify-center">
                        <i class="fa-solid fa-wrench text-orange-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-orange-600"><span data-metric="maintenance_due" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">Upcoming</p>
            </a>

            <a href="{{ route('admin.equipment.assets.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition w-full">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Equip. Under Maint.</p>
                    <div class="w-9 h-9 rounded-xl bg-rose-50 flex items-center justify-center">
                        <i class="fa-solid fa-screwdriver-wrench text-rose-500 text-sm"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-900"><span data-metric="equipment_under_maintenance" class="sk animate-pulse w-10 h-7">&nbsp;</span></p>
                <p class="text-xs text-slate-400 mt-1">In Maintenance</p>
            </a>

        </div>
    </div>

    {{-- ── Project Health + Operational Flow ─────────────────────────────────── --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

        {{-- Overall Project Health --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Overall Project Health</h2>
                    <p class="text-sm text-slate-500 mt-1">Progress, delay risk and completion summary</p>
                </div>
                <a href="{{ route('admin.reports.project-site.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700 whitespace-nowrap">
                    View All Projects <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                <div class="rounded-xl bg-slate-50 p-3 text-center">
                    <p class="text-xs text-slate-500 mb-1">Avg Progress</p>
                    <p class="text-xl font-bold text-slate-900"><span data-ph-metric="avg_progress" class="sk animate-pulse w-10 h-6 inline-block">&nbsp;</span></p>
                </div>
                <div class="rounded-xl bg-green-50 p-3 text-center">
                    <p class="text-xs text-green-700 mb-1">On Track</p>
                    <p class="text-xl font-bold text-green-700"><span data-ph-metric="on_track" class="sk animate-pulse w-6 h-6 inline-block">&nbsp;</span></p>
                </div>
                <div class="rounded-xl bg-orange-50 p-3 text-center">
                    <p class="text-xs text-orange-700 mb-1">At Risk</p>
                    <p class="text-xl font-bold text-orange-700"><span data-ph-metric="at_risk" class="sk animate-pulse w-6 h-6 inline-block">&nbsp;</span></p>
                </div>
                <div class="rounded-xl bg-red-50 p-3 text-center">
                    <p class="text-xs text-red-700 mb-1">Delayed</p>
                    <p class="text-xl font-bold text-red-700"><span data-ph-metric="delayed" class="sk animate-pulse w-6 h-6 inline-block">&nbsp;</span></p>
                </div>
            </div>

            <div id="project-health-list" class="space-y-3">
                @for ($i = 0; $i < 4; $i++)
                <div class="animate-pulse">
                    <div class="flex items-center justify-between mb-1">
                        <div class="sk h-3 w-32">&nbsp;</div>
                        <div class="sk h-3 w-16">&nbsp;</div>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100"></div>
                </div>
                @endfor
            </div>

            <div id="project-health-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load project health.</p>
                <button onclick="loadProjectHealth()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>

        {{-- Operational Flow --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Operational Flow</h2>
                    <p class="text-sm text-slate-500 mt-1">Project, material and equipment movement overview</p>
                </div>
                <a href="{{ route('admin.reports.project-site.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700 whitespace-nowrap">
                    View Full Flow <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                </a>
            </div>

            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Project & Material Flow</p>
            <div id="op-flow-grid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-7 gap-2 mb-5">
                @for ($i = 0; $i < 7; $i++)
                <div class="flex flex-col items-center gap-1">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 animate-pulse"></div>
                    <div class="sk h-3 w-6 animate-pulse">&nbsp;</div>
                    <div class="sk h-2 w-10 animate-pulse">&nbsp;</div>
                </div>
                @endfor
            </div>

            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Equipment Flow</p>
            <div id="eq-flow-grid" class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                @for ($i = 0; $i < 6; $i++)
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 animate-pulse"></div>
                    <div class="sk h-3 w-6 animate-pulse">&nbsp;</div>
                    <div class="sk h-2 w-10 animate-pulse">&nbsp;</div>
                </div>
                @endfor
            </div>

            <div id="op-flow-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center mt-4">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load operational flow.</p>
                <button onclick="loadProjectHealth()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>
    </div>

    {{-- ── Charts Section ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-6 mb-6">

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Project Progress</h3>
            <p class="text-xs text-slate-400 mb-4">Project wise completion %</p>
            <div class="chart-container" id="chart-project-wrap">
                <div class="flex items-center justify-center h-full animate-pulse">
                    <div class="sk w-full h-full rounded-xl">&nbsp;</div>
                </div>
                <canvas id="projectProgressChart" class="hidden"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Inventory Stock Status</h3>
            <p class="text-xs text-slate-400 mb-4">Stock status by availability</p>
            <div class="chart-container" id="chart-inv-wrap">
                <div class="flex items-center justify-center h-full animate-pulse">
                    <div class="sk w-full h-full rounded-xl">&nbsp;</div>
                </div>
                <canvas id="inventoryChart" class="hidden"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Purchase Request Status</h3>
            <p class="text-xs text-slate-400 mb-4">Current purchase request overview</p>
            <div class="chart-container" id="chart-purch-wrap">
                <div class="flex items-center justify-center h-full animate-pulse">
                    <div class="sk w-full h-full rounded-xl">&nbsp;</div>
                </div>
                <canvas id="purchaseChart" class="hidden"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Attendance Trend</h3>
            <p class="text-xs text-slate-400 mb-4">Last 7 days employee attendance</p>
            <div class="chart-container" id="chart-att-wrap">
                <div class="flex items-center justify-center h-full animate-pulse">
                    <div class="sk w-full h-full rounded-xl">&nbsp;</div>
                </div>
                <canvas id="attendanceChart" class="hidden"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Revenue / Cost Trend</h3>
            <p class="text-xs text-slate-400 mb-4">Last 12 months financial overview</p>
            <div class="chart-container" id="chart-rev-wrap">
                <div class="flex items-center justify-center h-full animate-pulse">
                    <div class="sk w-full h-full rounded-xl">&nbsp;</div>
                </div>
                <canvas id="revenueChart" class="hidden"></canvas>
            </div>
        </div>

    </div>

    {{-- ── Needs Attention + Recent Progress Reports ───────────────────────────── --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

        {{-- Needs Attention --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Needs Attention</h2>
                    <p class="text-sm text-slate-500 mt-1">Critical alerts and pending actions</p>
                </div>
                <a href="{{ route('admin.approvals.inbox.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">View All</a>
            </div>
            <div id="attention-list" class="space-y-3">
                @for ($i = 0; $i < 3; $i++)
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4 animate-pulse">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-200 flex-shrink-0"></div>
                        <div class="flex-1">
                            <div class="sk h-3 w-28 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-40">&nbsp;</div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            <div id="attention-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load alerts.</p>
                <button onclick="loadWidgets()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>

        {{-- Recent Progress Reports --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Recent Progress Reports</h2>
                    <p class="text-sm text-slate-500 mt-1">Latest daily and weekly progress updates</p>
                </div>
                <a href="{{ route('admin.progress-reports.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">View All</a>
            </div>
            <div id="progress-reports-list" class="space-y-3">
                @for ($i = 0; $i < 4; $i++)
                <div class="rounded-xl border border-slate-200 p-4 animate-pulse">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="sk h-3 w-24 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-40 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-20">&nbsp;</div>
                        </div>
                        <div class="sk h-6 w-12 rounded-full">&nbsp;</div>
                    </div>
                </div>
                @endfor
            </div>
            <div id="progress-reports-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load progress reports.</p>
                <button onclick="loadProgressReports()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>
    </div>

    {{-- ── Maintenance Watchlist + Low Stock Materials ─────────────────────────── --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

        {{-- Maintenance Watchlist --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Maintenance Watchlist</h2>
                    <p class="text-sm text-slate-500 mt-1">Upcoming and overdue service reminders</p>
                </div>
                <a href="{{ route('admin.equipment.maintenance.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">View All</a>
            </div>
            <div id="maintenance-list" class="space-y-3">
                @for ($i = 0; $i < 4; $i++)
                <div class="rounded-xl border border-slate-200 p-4 animate-pulse">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-200 flex-shrink-0"></div>
                        <div class="flex-1">
                            <div class="sk h-3 w-28 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-40 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-20">&nbsp;</div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            <div id="maintenance-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load maintenance data.</p>
                <button onclick="loadMaintenance()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>

        {{-- Low Stock Materials --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Low Stock Materials</h2>
                    <p class="text-sm text-slate-500 mt-1">Materials below threshold level</p>
                </div>
                <a href="{{ route('admin.reports.inventory.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">View All</a>
            </div>
            <div id="stock-alerts-list" class="space-y-3">
                @for ($i = 0; $i < 4; $i++)
                <div class="rounded-xl border border-slate-200 p-4 animate-pulse">
                    <div class="flex justify-between gap-3 mb-2">
                        <div>
                            <div class="sk h-3 w-28 mb-1">&nbsp;</div>
                            <div class="sk h-2 w-36">&nbsp;</div>
                        </div>
                        <div class="sk h-5 w-12 rounded-full">&nbsp;</div>
                    </div>
                    <div class="h-1.5 rounded-full bg-slate-100 mt-3"></div>
                </div>
                @endfor
            </div>
            <div id="stock-alerts-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
                <p class="text-sm text-red-600">Failed to load stock alerts.</p>
                <button onclick="loadStockAlerts()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
            </div>
        </div>
    </div>

    {{-- ── Transfers In Transit ─────────────────────────────────────────────────── --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm mb-6">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Transfers In Transit</h2>
                <p class="text-sm text-slate-500 mt-1">Approved dispatches awaiting final receipt</p>
            </div>
            <a href="{{ route('admin.material-transfers.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">View All</a>
        </div>
        <div id="transfers-list" class="space-y-3">
            @for ($i = 0; $i < 3; $i++)
            <div class="rounded-xl border border-slate-200 p-4 animate-pulse">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-200 flex-shrink-0"></div>
                    <div>
                        <div class="sk h-3 w-24 mb-1">&nbsp;</div>
                        <div class="sk h-2 w-40">&nbsp;</div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
        <div id="transfers-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-6 text-center">
            <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl mb-2"></i>
            <p class="text-sm text-red-600">Failed to load transfers.</p>
            <button onclick="loadTransfers()" class="mt-2 text-xs font-semibold text-red-700 underline">Retry</button>
        </div>
    </div>

    {{-- ── Equipment + HR + Occupancy + Media + Reports ────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5 gap-6 mb-6">

        {{-- Equipment Overview --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900">Equipment Overview</h3>
                <a href="{{ route('admin.equipment.assets.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold">View All</a>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded-xl bg-blue-50 p-3 text-center">
                    <i class="fa-solid fa-database text-blue-500 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="total" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">Total</p>
                </div>
                <div class="rounded-xl bg-green-50 p-3 text-center">
                    <i class="fa-solid fa-circle-check text-green-500 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="available" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">Available</p>
                </div>
                <div class="rounded-xl bg-amber-50 p-3 text-center">
                    <i class="fa-solid fa-truck-arrow-right text-amber-500 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="dispatched" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">Dispatched</p>
                </div>
                <div class="rounded-xl bg-teal-50 p-3 text-center">
                    <i class="fa-solid fa-gears text-teal-500 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="in_use" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">In Use</p>
                </div>
                <div class="rounded-xl bg-orange-50 p-3 text-center">
                    <i class="fa-solid fa-wrench text-orange-500 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="under_maintenance" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">Under Maint.</p>
                </div>
                <div class="rounded-xl bg-slate-100 p-3 text-center">
                    <i class="fa-solid fa-box-archive text-slate-400 text-sm mb-1"></i>
                    <p class="text-lg font-bold text-slate-900"><span data-eq-metric="retired" class="sk animate-pulse w-8 h-5 inline-block">&nbsp;</span></p>
                    <p class="text-[10px] text-slate-500">Retired</p>
                </div>
            </div>
            <div id="equipment-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-3 py-4 text-center mt-3">
                <p class="text-xs text-red-600">Load error. <button onclick="loadEquipment()" class="underline font-semibold">Retry</button></p>
            </div>
        </div>

        {{-- HR & Attendance Today --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900">HR & Attendance Today</h3>
                <a href="{{ route('admin.attendance.reports.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold">View All</a>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-users text-slate-500 text-sm w-4"></i>
                        <span class="text-sm text-slate-600">Total Employees</span>
                    </div>
                    <span class="text-sm font-bold text-slate-900"><span data-hr-metric="total_employees" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex items-center justify-between bg-green-50 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user-check text-green-600 text-sm w-4"></i>
                        <span class="text-sm text-green-700">Present</span>
                    </div>
                    <span class="text-sm font-bold text-green-700"><span data-hr-metric="present" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex items-center justify-between bg-red-50 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user-xmark text-red-500 text-sm w-4"></i>
                        <span class="text-sm text-red-600">Absent</span>
                    </div>
                    <span class="text-sm font-bold text-red-600"><span data-hr-metric="absent" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex items-center justify-between bg-amber-50 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user-clock text-amber-500 text-sm w-4"></i>
                        <span class="text-sm text-amber-700">Late</span>
                    </div>
                    <span class="text-sm font-bold text-amber-700"><span data-hr-metric="late" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex items-center justify-between bg-blue-50 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-umbrella-beach text-blue-500 text-sm w-4"></i>
                        <span class="text-sm text-blue-700">On Leave</span>
                    </div>
                    <span class="text-sm font-bold text-blue-700"><span data-hr-metric="on_leave" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
            </div>
            <div id="hr-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-3 py-4 text-center mt-3">
                <p class="text-xs text-red-600">Load error. <button onclick="loadHr()" class="underline font-semibold">Retry</button></p>
            </div>
        </div>

        {{-- Occupancy Overview --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900">Occupancy Overview</h3>
                <a href="{{ route('admin.occupancy.allocations.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold">View All</a>
            </div>
            <div class="flex items-center justify-center mb-4">
                <div class="relative w-28 h-28">
                    <canvas id="occupancyDonut"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-slate-900" id="occupancy-rate-text">
                            <span class="sk animate-pulse w-10 h-7 inline-block">&nbsp;</span>
                        </span>
                        <span class="text-[10px] text-slate-400">Occupancy</span>
                    </div>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Total Units</span>
                    <span class="font-semibold text-slate-900"><span data-occ-metric="total_units" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-green-600">Occupied</span>
                    <span class="font-semibold text-green-700"><span data-occ-metric="occupied" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-blue-600">Available</span>
                    <span class="font-semibold text-blue-700"><span data-occ-metric="available" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-amber-600">Reserved</span>
                    <span class="font-semibold text-amber-700"><span data-occ-metric="reserved" class="sk animate-pulse w-8 h-4 inline-block">&nbsp;</span></span>
                </div>
            </div>
            <div id="occupancy-error" class="section-error rounded-xl border border-dashed border-red-200 bg-red-50 px-3 py-4 text-center mt-3">
                <p class="text-xs text-red-600">Load error. <button onclick="loadOccupancy()" class="underline font-semibold">Retry</button></p>
            </div>
        </div>

        {{-- Recent Site Media --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900">Recent Site Media</h3>
                <a href="{{ route('admin.media-library.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold">View All</a>
            </div>
            <div id="media-grid" class="grid grid-cols-2 gap-2 mb-3">
                @for ($i = 0; $i < 4; $i++)
                <div class="aspect-square rounded-xl bg-slate-200 animate-pulse"></div>
                @endfor
            </div>
            <a href="{{ route('admin.media-library.index') }}" class="w-full flex items-center justify-center gap-2 border border-slate-200 rounded-xl py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                <i class="fa-solid fa-images text-orange-500"></i> View Media Library
            </a>
        </div>

        {{-- Reports Center --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900">Reports Center</h3>
                <a href="{{ route('admin.reports.project-site.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold">View All</a>
            </div>
            <div class="space-y-1.5">
                <a href="{{ route('admin.reports.project-site.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-orange-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-orange-50 group-hover:bg-orange-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-building text-orange-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Site & Project Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Progress and site summary</p>
                    </div>
                </a>
                <a href="{{ route('admin.reports.inventory.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-blue-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 group-hover:bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-boxes-stacked text-blue-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Inventory Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Stock and material usage</p>
                    </div>
                </a>
                <a href="{{ route('admin.attendance.reports.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-green-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-green-50 group-hover:bg-green-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user-check text-green-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Attendance Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Employee attendance trends</p>
                    </div>
                </a>
                <a href="{{ route('admin.equipment.reports.status.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-amber-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 group-hover:bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-gears text-amber-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Equipment Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Equipment usage & movement</p>
                    </div>
                </a>
                <a href="{{ route('admin.maintenance.reports.summary.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-teal-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 group-hover:bg-teal-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-wrench text-teal-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Maintenance Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Service and repair history</p>
                    </div>
                </a>
                <a href="{{ route('admin.purchasing.reorders.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-purple-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 group-hover:bg-purple-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-cart-shopping text-purple-500 text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-900">Purchase Reports</p>
                        <p class="text-[10px] text-slate-400 truncate">Procurement and ordering</p>
                    </div>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    // ── Config ──────────────────────────────────────────────────────────────────
    const CSRF   = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const BASE   = '{{ url("/dashboard/api") }}';
    const FETCH_OPTS = { headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } };

    let occupancyChart = null;

    // ── Helpers ─────────────────────────────────────────────────────────────────
    function api(path) {
        return fetch(BASE + path, FETCH_OPTS).then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        });
    }

    function setText(selector, value) {
        document.querySelectorAll(selector).forEach(el => {
            el.className = '';
            el.textContent = value;
        });
    }

    function showError(id) {
        const el = document.getElementById(id);
        if (el) { el.style.display = 'block'; }
    }

    function hideSkeleton(containerId) {
        const el = document.getElementById(containerId);
        if (el) el.innerHTML = '';
    }

    function emptyState(icon, title, sub) {
        return `<div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                    <i class="fa-solid ${icon} text-slate-300 text-2xl mb-2"></i>
                    <p class="text-sm font-semibold text-slate-700">${title}</p>
                    ${sub ? `<p class="text-xs text-slate-400 mt-1">${sub}</p>` : ''}
                </div>`;
    }

    // ── Chart base options ───────────────────────────────────────────────────────
    const baseOpts = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
    };

    function revealChart(wrapId, canvasId) {
        const wrap   = document.getElementById(wrapId);
        const canvas = document.getElementById(canvasId);
        if (wrap) wrap.querySelector(':first-child')?.remove();
        if (canvas) canvas.classList.remove('hidden');
        return canvas;
    }

    // ── 1. Widgets ───────────────────────────────────────────────────────────────
    function loadWidgets() {
        api('/widgets').then(d => {
            const keys = [
                'total_sites','active_projects','total_employees','todays_attendance',
                'pending_approvals','material_requests','low_stock_alerts','purchase_requests',
                'transfers_in_transit','maintenance_due','equipment_under_maintenance'
            ];
            keys.forEach(k => setText('[data-metric="'+k+'"]', d[k] ?? 0));
            renderAttention(d);
        }).catch(() => showError('attention-error'));
    }

    function renderAttention(d) {
        const list  = document.getElementById('attention-list');
        if (!list) return;
        let html = '';

        if ((d.low_stock_alerts ?? 0) > 0) {
            html += `<div class="rounded-xl border border-red-100 bg-red-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-red-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-red-700 text-sm">Low Stock Alert</p>
                            <p class="text-xs text-red-600 mt-0.5">${d.low_stock_alerts} material(s) below threshold</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs font-semibold bg-red-100 text-red-700 px-2 py-0.5 rounded-full">High</span>
                        <a href="{{ route('admin.reports.inventory.index') }}" class="text-xs font-semibold text-red-700 hover:underline">View</a>
                    </div>
                </div>
            </div>`;
        }

        if ((d.maintenance_due ?? 0) > 0) {
            html += `<div class="rounded-xl border border-orange-100 bg-orange-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-wrench text-orange-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-orange-700 text-sm">Maintenance Due</p>
                            <p class="text-xs text-orange-600 mt-0.5">${d.maintenance_due} equipment service plan(s) upcoming</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs font-semibold bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full">Medium</span>
                        <a href="{{ route('admin.equipment.maintenance.index') }}" class="text-xs font-semibold text-orange-700 hover:underline">View</a>
                    </div>
                </div>
            </div>`;
        }

        if ((d.pending_approvals ?? 0) > 0) {
            html += `<div class="rounded-xl border border-purple-100 bg-purple-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-clipboard-check text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-purple-700 text-sm">Pending Approvals</p>
                            <p class="text-xs text-purple-600 mt-0.5">${d.pending_approvals} request(s) waiting for review</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs font-semibold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">Medium</span>
                        <a href="{{ route('admin.approvals.inbox.index') }}" class="text-xs font-semibold text-purple-700 hover:underline">View</a>
                    </div>
                </div>
            </div>`;
        }

        if ((d.transfers_in_transit ?? 0) > 0) {
            html += `<div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-truck text-indigo-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-indigo-700 text-sm">Transfer In Transit</p>
                            <p class="text-xs text-indigo-600 mt-0.5">${d.transfers_in_transit} transfer(s) currently moving</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs font-semibold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">Low</span>
                        <a href="{{ route('admin.material-transfers.index') }}" class="text-xs font-semibold text-indigo-700 hover:underline">View</a>
                    </div>
                </div>
            </div>`;
        }

        if (!html) {
            html = `<div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                        <i class="fa-solid fa-circle-check text-green-400 text-2xl mb-2"></i>
                        <p class="text-sm font-semibold text-slate-700">All clear! No critical alerts.</p>
                        <p class="text-xs text-slate-400 mt-1">Everything is running smoothly.</p>
                    </div>`;
        }
        list.innerHTML = html;
    }

    // ── 2. Project Health ────────────────────────────────────────────────────────
    function loadProjectHealth() {
        document.getElementById('project-health-error').style.display = 'none';
        document.getElementById('op-flow-error').style.display = 'none';

        api('/project-health').then(d => {
            renderProjectHealth(d.project_health ?? {});
            renderOpFlow(d.operational_flow ?? {});
            renderEqFlow(d.equipment_flow ?? {});
        }).catch(() => {
            showError('project-health-error');
            showError('op-flow-error');
        });
    }

    function renderProjectHealth(ph) {
        setText('[data-ph-metric="avg_progress"]', (ph.average_progress ?? 0) + '%');
        setText('[data-ph-metric="on_track"]',     ph.on_track  ?? 0);
        setText('[data-ph-metric="at_risk"]',      ph.at_risk   ?? 0);
        setText('[data-ph-metric="delayed"]',      ph.delayed   ?? 0);

        const list = document.getElementById('project-health-list');
        if (!list) return;
        const projects = ph.projects ?? [];
        if (projects.length === 0) {
            list.innerHTML = emptyState('fa-chart-line', 'No project data available.');
            return;
        }

        const barColor   = { on_track:'bg-green-500', at_risk:'bg-orange-500', delayed:'bg-red-500', completed:'bg-blue-500' };
        const badgeColor = { on_track:'bg-green-100 text-green-700', at_risk:'bg-orange-100 text-orange-700', delayed:'bg-red-100 text-red-700', completed:'bg-blue-100 text-blue-700' };

        list.innerHTML = projects.map(p => {
            const pct    = p.progress ?? 0;
            const st     = p.status   ?? 'on_track';
            const bar    = barColor[st]   ?? 'bg-orange-500';
            const badge  = badgeColor[st] ?? 'bg-slate-100 text-slate-700';
            const label  = st.replace(/_/g,' ').replace(/\b\w/g, c => c.toUpperCase());
            return `<div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-medium text-slate-700 truncate max-w-[60%]">${esc(p.name)}</span>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="text-xs font-semibold text-slate-900">${pct}%</span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full ${badge}">${label}</span>
                    </div>
                </div>
                <div class="h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full ${bar}" style="width:${Math.min(100,pct)}%"></div>
                </div>
            </div>`;
        }).join('');
    }

    function renderOpFlow(flow) {
        const steps = [
            { label:'Project Created',  icon:'fa-folder-plus',    count: flow.project_created  ?? 0, color:'text-blue-600 bg-blue-50'   },
            { label:'Site Assigned',    icon:'fa-location-dot',   count: flow.site_assigned    ?? 0, color:'text-orange-600 bg-orange-50'},
            { label:'Material Request', icon:'fa-box',            count: flow.material_request ?? 0, color:'text-amber-600 bg-amber-50'  },
            { label:'Purchase Request', icon:'fa-cart-shopping',  count: flow.purchase_request ?? 0, color:'text-sky-600 bg-sky-50'      },
            { label:'Work Progress',    icon:'fa-hammer',         count: flow.work_progress    ?? 0, color:'text-green-600 bg-green-50'  },
            { label:'Approval',         icon:'fa-circle-check',   count: flow.approval         ?? 0, color:'text-purple-600 bg-purple-50'},
            { label:'Report Generated', icon:'fa-file-lines',     count: flow.report_generated ?? 0, color:'text-teal-600 bg-teal-50'   },
        ];
        const grid = document.getElementById('op-flow-grid');
        if (grid) grid.innerHTML = steps.map(s => {
            const [text, bg] = s.color.split(' ');
            return `<div class="flex flex-col items-center gap-1 text-center">
                <div class="w-12 h-12 rounded-xl ${bg} flex items-center justify-center mx-auto">
                    <i class="fa-solid ${s.icon} ${text} text-sm"></i>
                </div>
                <span class="text-base font-bold text-slate-900">${s.count}</span>
                <span class="text-[10px] text-slate-500 leading-tight">${s.label}</span>
            </div>`;
        }).join('');
    }

    function renderEqFlow(flow) {
        const steps = [
            { label:'Registered',   icon:'fa-database',         count: flow.registered      ?? 0, color:'text-blue-600 bg-blue-50'   },
            { label:'Dispatched',   icon:'fa-truck-arrow-right', count: flow.dispatched      ?? 0, color:'text-amber-600 bg-amber-50'  },
            { label:'In Transit',   icon:'fa-truck',             count: flow.in_transit      ?? 0, color:'text-orange-600 bg-orange-50'},
            { label:'In Use',       icon:'fa-gears',             count: flow.in_use          ?? 0, color:'text-green-600 bg-green-50'  },
            { label:'Maint. Due',   icon:'fa-wrench',            count: flow.maintenance_due ?? 0, color:'text-red-600 bg-red-50'      },
            { label:'Available',    icon:'fa-circle-check',      count: flow.available       ?? 0, color:'text-teal-600 bg-teal-50'    },
        ];
        const grid = document.getElementById('eq-flow-grid');
        if (grid) grid.innerHTML = steps.map(s => {
            const [text, bg] = s.color.split(' ');
            return `<div class="flex flex-col items-center gap-1 text-center">
                <div class="w-10 h-10 rounded-xl ${bg} flex items-center justify-center mx-auto">
                    <i class="fa-solid ${s.icon} ${text} text-sm"></i>
                </div>
                <span class="text-base font-bold text-slate-900">${s.count}</span>
                <span class="text-[10px] text-slate-500 leading-tight">${s.label}</span>
            </div>`;
        }).join('');
    }

    // ── 3. Charts ────────────────────────────────────────────────────────────────
    function loadCharts() {
        api('/charts').then(d => {
            initProjectProgressChart(d);
            initInventoryChart(d.inventory_stock_status ?? {});
            initPurchaseChart(d.purchase_request_status ?? {});
            initAttendanceChart(d.attendance_trend ?? {});
            initRevenueChart(d.revenue_cost_trend ?? {});
        }).catch(() => {
            ['chart-project-wrap','chart-inv-wrap','chart-purch-wrap','chart-att-wrap','chart-rev-wrap'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = `<div class="flex items-center justify-center h-full text-xs text-red-500">
                    Failed to load. <button onclick="loadCharts()" class="ml-1 underline font-semibold">Retry</button></div>`;
            });
        });
    }

    function initProjectProgressChart(d) {
        const canvas = revealChart('chart-project-wrap', 'projectProgressChart');
        if (!canvas) return;
        const reports = d.attendance_trend?.labels ?? []; // reuse attendance for x-axis context
        // Use inventory + purchase data for a combined view since project data is in projectHealth
        // The bar chart here shows purchase request counts as project activity proxy
        const labels  = d.revenue_cost_trend?.labels  ?? ['No Data'];
        const vals    = d.revenue_cost_trend?.cost     ?? [0];
        const colors  = vals.map(v => v > 0 ? '#F97316' : '#E5E7EB');
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{ data: vals, backgroundColor: colors, borderRadius: 6, borderSkipped: false }]
            },
            options: { ...baseOpts, scales: {
                x: { grid:{display:false}, ticks:{font:{size:8},color:'#64748B'} },
                y: { grid:{color:'#F1F5F9'}, ticks:{font:{size:9},color:'#64748B'}, beginAtZero: true }
            }}
        });
    }

    function initInventoryChart(inv) {
        const canvas = revealChart('chart-inv-wrap', 'inventoryChart');
        if (!canvas) return;
        const vals = [inv.available ?? 0, inv.low_stock ?? 0, inv.out_of_stock ?? 0, inv.reserved ?? 0];
        const total = vals.reduce((a,b)=>a+b,0);
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Available','Low Stock','Out of Stock','Reserved'],
                datasets: [{ data: total > 0 ? vals : [1,0,0,0], backgroundColor:['#16A34A','#F59E0B','#DC2626','#2563EB'], borderWidth:0, hoverOffset:6 }]
            },
            options: { ...baseOpts, cutout:'65%', plugins:{ legend:{ display:true, position:'bottom', labels:{ font:{size:9}, color:'#64748B', boxWidth:8, padding:6 } } } }
        });
    }

    function initPurchaseChart(purch) {
        const canvas = revealChart('chart-purch-wrap', 'purchaseChart');
        if (!canvas) return;
        const vals  = [purch.pending??0, purch.approved??0, purch.ordered??0, purch.received??0, purch.rejected??0];
        const total = vals.reduce((a,b)=>a+b,0);
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Pending','Approved','Ordered','Received','Rejected'],
                datasets: [{ data: total > 0 ? vals : [1,0,0,0,0], backgroundColor:['#F59E0B','#16A34A','#2563EB','#0D9488','#DC2626'], borderWidth:0, hoverOffset:6 }]
            },
            options: { ...baseOpts, cutout:'65%', plugins:{ legend:{ display:true, position:'bottom', labels:{ font:{size:9}, color:'#64748B', boxWidth:8, padding:6 } } } }
        });
    }

    function initAttendanceChart(att) {
        const canvas = revealChart('chart-att-wrap', 'attendanceChart');
        if (!canvas) return;
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: att.labels ?? [],
                datasets: [
                    { label:'Present', data: att.present??[], borderColor:'#16A34A', backgroundColor:'rgba(22,163,74,0.08)', borderWidth:2, tension:0.4, pointRadius:3, fill:true },
                    { label:'Absent',  data: att.absent??[],  borderColor:'#DC2626', backgroundColor:'rgba(220,38,38,0.05)',  borderWidth:2, tension:0.4, pointRadius:3, fill:false }
                ]
            },
            options: { ...baseOpts, scales:{
                x: { grid:{display:false}, ticks:{font:{size:9},color:'#94A3B8'} },
                y: { grid:{color:'#F1F5F9'}, ticks:{font:{size:9},color:'#94A3B8'}, beginAtZero:true }
            }, plugins:{ legend:{ display:true, position:'bottom', labels:{ font:{size:9}, color:'#64748B', boxWidth:8, padding:6 } } } }
        });
    }

    function initRevenueChart(rev) {
        const canvas = revealChart('chart-rev-wrap', 'revenueChart');
        if (!canvas) return;
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: rev.labels ?? [],
                datasets: [
                    { label:'Revenue', data: rev.revenue??[], borderColor:'#16A34A', backgroundColor:'rgba(22,163,74,0.06)', borderWidth:2, tension:0.4, pointRadius:2, fill:true },
                    { label:'Cost',    data: rev.cost??[],    borderColor:'#DC2626', backgroundColor:'rgba(220,38,38,0.04)',  borderWidth:2, tension:0.4, pointRadius:2, fill:false }
                ]
            },
            options: { ...baseOpts, scales:{
                x: { grid:{display:false}, ticks:{font:{size:9},color:'#94A3B8'} },
                y: { grid:{color:'#F1F5F9'}, ticks:{font:{size:9},color:'#94A3B8'}, beginAtZero:true }
            }, plugins:{ legend:{ display:true, position:'bottom', labels:{ font:{size:9}, color:'#64748B', boxWidth:8, padding:6 } } } }
        });
    }

    // ── 4. Maintenance ───────────────────────────────────────────────────────────
    function loadMaintenance() {
        document.getElementById('maintenance-error').style.display = 'none';
        api('/maintenance').then(reminders => {
            const list = document.getElementById('maintenance-list');
            if (!list) return;
            if (!reminders.length) {
                list.innerHTML = emptyState('fa-screwdriver-wrench','No maintenance reminders active.','Plans approaching due thresholds will appear here.');
                return;
            }
            list.innerHTML = reminders.map(r => {
                const overdue    = r.state === 'overdue';
                const badgeCls   = overdue ? 'bg-red-50 text-red-700 border-red-200' : 'bg-orange-50 text-orange-700 border-orange-200';
                const iconBg     = overdue ? 'bg-red-50'    : 'bg-orange-50';
                const iconColor  = overdue ? 'text-red-500' : 'text-orange-500';
                return `<div class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg ${iconBg} flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-wrench ${iconColor} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 text-sm truncate">${esc(r.equipment_name)}</p>
                                <p class="text-xs text-slate-500 mt-0.5">${esc(r.plan_name)} · ${esc(r.site_name)}</p>
                                <p class="text-xs text-slate-400 mt-1">Due: ${esc(r.due_date)}</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold border rounded-full px-2 py-0.5 flex-shrink-0 ${badgeCls}">
                            ${r.state.charAt(0).toUpperCase() + r.state.slice(1)}
                        </span>
                    </div>
                </div>`;
            }).join('');
        }).catch(() => showError('maintenance-error'));
    }

    // ── 5. Stock Alerts ──────────────────────────────────────────────────────────
    function loadStockAlerts() {
        document.getElementById('stock-alerts-error').style.display = 'none';
        api('/stock-alerts').then(alerts => {
            const list = document.getElementById('stock-alerts-list');
            if (!list) return;
            if (!alerts.length) {
                list.innerHTML = emptyState('fa-boxes-stacked','No low stock alerts.','All materials are above threshold.');
                return;
            }
            list.innerHTML = alerts.map(a => {
                const onHand    = a.quantity_on_hand ?? 0;
                const threshold = a.threshold        ?? 1;
                const pct       = threshold > 0 ? Math.min(100, (onHand / threshold) * 100) : 0;
                const stockColor= onHand <= 0 ? 'bg-red-500' : 'bg-orange-500';
                const statusLabel = onHand <= 0 ? 'Out of Stock' : 'Low';
                const statusBadge = onHand <= 0 ? 'bg-red-50 text-red-700' : 'bg-orange-50 text-orange-700';
                return `<div class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 text-sm truncate">${esc(a.material_name)}</p>
                            <p class="text-xs text-slate-500 mt-0.5">${esc(a.site_name)} · ${esc(a.store_name)}</p>
                        </div>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full flex-shrink-0 ${statusBadge}">${statusLabel}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span>On hand: ${onHand.toLocaleString()}</span>
                        <span>Threshold: ${threshold.toLocaleString()}</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-slate-100">
                        <div class="h-1.5 rounded-full ${stockColor}" style="width:${pct.toFixed(1)}%"></div>
                    </div>
                </div>`;
            }).join('');
        }).catch(() => showError('stock-alerts-error'));
    }

    // ── 6. Transfers ─────────────────────────────────────────────────────────────
    function loadTransfers() {
        document.getElementById('transfers-error').style.display = 'none';
        api('/transfers').then(transfers => {
            const list = document.getElementById('transfers-list');
            if (!list) return;
            if (!transfers.length) {
                list.innerHTML = `<div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-8 py-10 text-center">
                    <i class="fa-solid fa-truck text-slate-300 text-3xl mb-3"></i>
                    <p class="text-sm font-semibold text-slate-700">No transfers are currently in transit.</p>
                    <p class="text-xs text-slate-400 mt-1">Dispatched transfers will appear here automatically.</p>
                    <a href="{{ route('admin.material-transfers.index') }}" class="mt-4 inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                        <i class="fa-solid fa-truck"></i> View Transfers
                    </a>
                </div>`;
                return;
            }
            list.innerHTML = transfers.map(t => `
                <div class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-truck text-indigo-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 text-sm">${esc(t.transfer_number)}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    ${esc(t.source_site)}
                                    <i class="fa-solid fa-arrow-right text-slate-300 mx-1 text-[10px]"></i>
                                    ${esc(t.destination_site)}
                                </p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full capitalize">
                            ${esc(t.status)}
                        </span>
                    </div>
                </div>`).join('');
        }).catch(() => showError('transfers-error'));
    }

    // ── 7. Progress Reports ──────────────────────────────────────────────────────
    function loadProgressReports() {
        document.getElementById('progress-reports-error').style.display = 'none';
        api('/progress-reports').then(reports => {
            const list = document.getElementById('progress-reports-list');
            if (!list) return;
            if (!reports.length) {
                list.innerHTML = emptyState('fa-file-lines','No recent progress reports available.');
                return;
            }
            list.innerHTML = reports.map(pr => {
                const pct   = pr.progress_percentage ?? 0;
                const badge = pct >= 70 ? 'bg-green-50 text-green-700' : (pct >= 40 ? 'bg-orange-50 text-orange-700' : 'bg-red-50 text-red-700');
                const label = pct >= 70 ? 'On Track' : (pct >= 40 ? 'At Risk' : 'Delayed');
                return `<div class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 text-sm truncate">${esc(pr.report_number)}</p>
                            <p class="text-xs text-slate-500 mt-0.5 truncate">${esc(pr.project_name)} · ${esc(pr.site_name)}</p>
                            <p class="text-xs text-slate-400 mt-0.5">${esc(pr.report_date)}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full ${badge}">${pct.toFixed(1)}%</span>
                            <p class="text-xs text-slate-400 mt-1">${label}</p>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }).catch(() => showError('progress-reports-error'));
    }

    // ── 8. Equipment Summary ─────────────────────────────────────────────────────
    function loadEquipment() {
        document.getElementById('equipment-error').style.display = 'none';
        api('/equipment').then(d => {
            ['total','available','dispatched','in_use','under_maintenance','retired'].forEach(k => {
                setText('[data-eq-metric="'+k+'"]', d[k] ?? 0);
            });
        }).catch(() => showError('equipment-error'));
    }

    // ── 9. HR ────────────────────────────────────────────────────────────────────
    function loadHr() {
        document.getElementById('hr-error').style.display = 'none';
        api('/hr').then(d => {
            ['total_employees','present','absent','late','on_leave'].forEach(k => {
                setText('[data-hr-metric="'+k+'"]', d[k] ?? 0);
            });
        }).catch(() => showError('hr-error'));
    }

    // ── 10. Occupancy ────────────────────────────────────────────────────────────
    function loadOccupancy() {
        document.getElementById('occupancy-error').style.display = 'none';
        api('/occupancy').then(d => {
            const rate = d.occupancy_rate ?? 0;
            const rateEl = document.getElementById('occupancy-rate-text');
            if (rateEl) rateEl.textContent = rate + '%';

            ['total_units','occupied','available','reserved'].forEach(k => {
                setText('[data-occ-metric="'+k+'"]', d[k] ?? 0);
            });

            if (occupancyChart) { occupancyChart.destroy(); occupancyChart = null; }
            const ctx = document.getElementById('occupancyDonut');
            if (ctx) {
                occupancyChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        datasets: [{ data: [rate, Math.max(0, 100 - rate)], backgroundColor:['#FF6A00','#F1F5F9'], borderWidth:0 }]
                    },
                    options: { responsive:true, maintainAspectRatio:false, cutout:'78%', plugins:{ legend:{display:false}, tooltip:{enabled:false} } }
                });
            }
        }).catch(() => showError('occupancy-error'));
    }

    // ── 11. Media ────────────────────────────────────────────────────────────────
    function loadMedia() {
        api('/media').then(media => {
            const grid = document.getElementById('media-grid');
            if (!grid) return;
            if (!media.length) {
                grid.innerHTML = Array(4).fill(`<div class="aspect-square rounded-xl bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-image text-slate-300 text-2xl"></i></div>`).join('');
                return;
            }
            const items = [...media];
            while (items.length < 4) items.push(null);
            grid.innerHTML = items.slice(0,4).map(m => m
                ? `<div class="aspect-square rounded-xl overflow-hidden bg-slate-100">
                       <img src="${esc(m.url)}" alt="Site Media" class="w-full h-full object-cover loading-lazy">
                   </div>`
                : `<div class="aspect-square rounded-xl bg-slate-100 flex items-center justify-center">
                       <i class="fa-solid fa-image text-slate-300 text-2xl"></i>
                   </div>`
            ).join('');
        }).catch(() => {
            const grid = document.getElementById('media-grid');
            if (grid) grid.innerHTML = Array(4).fill(`<div class="aspect-square rounded-xl bg-slate-100 flex items-center justify-center">
                <i class="fa-solid fa-image text-slate-300 text-xl"></i></div>`).join('');
        });
    }

    // ── XSS-safe escape ─────────────────────────────────────────────────────────
    function esc(str) {
        if (str == null) return '—';
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── Boot: fire all concurrently ──────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        loadWidgets();
        loadProjectHealth();
        loadCharts();
        loadMaintenance();
        loadStockAlerts();
        loadTransfers();
        loadProgressReports();
        loadEquipment();
        loadHr();
        loadOccupancy();
        loadMedia();
    });

})();
</script>
@endpush
