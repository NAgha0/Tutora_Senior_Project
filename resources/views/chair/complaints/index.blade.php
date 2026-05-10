@extends('layouts.app')

@section('title', 'Complaints — Tutora')

@section('content')
@php
    $openBadge = $counts['open'] ?? 0;
$totalComplaints = array_sum($counts);
@endphp

<style>
    .chair-complaints-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }
    .chair-complaints-index .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, .78);
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
        color: var(--ink);
    }
    .chair-complaints-index .tu-main-shell .tu-card.tu-blue-stat-border { border: none; }
    .chair-complaints-index .tu-main-shell .tu-card.tu-blue-stat-border:hover { border-color: transparent; }
    .chair-complaints-index .tu-main-shell .tu-card.tu-complaints-list-card,
    .chair-complaints-index .tu-main-shell .tu-card.tu-complaints-list-card:hover { border: none; }
    .chair-complaints-index .tu-stats-summary-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        padding: 0;
        overflow: hidden;
    }
    .chair-complaints-index .tu-stat-segment {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        min-height: 72px;
    }
    .tu-filter-tab {
        min-height: 36px;
        padding: 0 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: rgba(15, 23, 42, .55);
    }
    .tu-filter-tab:hover { background: #f3f4f6; border-color: #cbd5e1; color: rgba(15, 23, 42, .7); }
    .tu-filter-tab.is-active { background: #f3f4f6; border-color: #bfdbfe; color: #1d4ed8; }
    .tu-filter-tab.is-active[data-complaint-filter="open"] { background: #ecfdf5; border-color: #6ee7b7; color: #047857; }
    .tu-filter-tab.is-active[data-complaint-filter="reviewed"] { background: #fffbeb; border-color: #fcd34d; color: #a16207; }
    .tu-filter-tab.is-active[data-complaint-filter="closed"] { background: #fff1f2; border-color: #fda4af; color: #be123c; }
    .tu-table-wrap { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; }
    .tu-complaints-table { width: 100%; table-layout: fixed; border-collapse: separate; border-spacing: 0; }
    .tu-complaints-table th, .tu-complaints-table td { padding: 14px 16px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
    .tu-complaints-table thead th {
        height: 46px;
        background: #f3f4f6;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: rgba(15, 23, 42, .55);
    }
    .tu-status-pill {
        min-height: 30px;
        padding: 0 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .tu-status-open { background: #d1fae5; color: #065f46; border-color: #6ee7b7; }
    .tu-status-reviewed { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
    .tu-status-closed { background: #ffe4e6; color: #9f1239; border-color: #fda4af; }
    .tu-empty-state { text-align: center; padding: 42px 14px; }
    .tu-empty-state p:first-of-type { font-size: 14px; font-weight: 700; color: var(--ink); }
    .tu-empty-state p:last-of-type { font-size: 11px; color: var(--ink-2); margin-top: 4px; }
    @media (max-width: 1024px) {
        .chair-complaints-index .tu-stats-summary-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .chair-complaints-index .tu-stats-summary-card { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="tu-page-shell chair-complaints-index">
    @include('chair.partials.sidebar')

    <main class="tu-main-shell">
        <header class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="tu-title">Complaints</h1>
                    <p class="tu-subtitle">Review student concerns and follow up when needed.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('chair.dashboard') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs" style="background:#2563eb;color:#ffffff;border:1px solid #1d4ed8;">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="tu-inline-alerts"><div class="tu-alert-success rounded-xl px-4 py-3 text-sm font-medium">{{ session('success') }}</div></div>
        @endif

        <div class="tu-stats-grid cols-4">
            <div class="tu-card tu-blue-stat-border tu-stats-summary-card tu-in tu-d-2">
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="triangle-alert" class="w-4 h-4 text-slate-500"></i></span>
                    <div class="tu-stat-copy"><p class="text-slate-800 font-medium">Total Complaints</p><p class="text-slate-900">{{ $totalComplaints }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="circle-dot" class="w-4 h-4 text-emerald-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-emerald-700 font-medium">Open</p><p class="text-slate-900">{{ $counts['open'] }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="scan-search" class="w-4 h-4 text-yellow-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-yellow-700 font-medium">Reviewed</p><p class="text-slate-900">{{ $counts['reviewed'] }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="check-circle-2" class="w-4 h-4 text-rose-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-rose-700 font-medium">Closed</p><p class="text-slate-900">{{ $counts['closed'] }}</p></div>
                </div>
            </div>
        </div>

        <div class="tu-card tu-complaints-list-card p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50"><i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i></span>
                    <div class="tu-card-copy">
                        <h2>Complaints</h2>
                        <p>{{ $totalComplaints }} complaint(s)</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 justify-end" id="tu-complaint-filters" role="tablist" aria-label="Filter complaints by status">
                    <button type="button" class="tu-filter-tab {{ $activeStatus === null ? 'is-active' : '' }}" data-complaint-filter="all" role="tab" aria-selected="{{ $activeStatus === null ? 'true' : 'false' }}">All</button>
                    <button type="button" class="tu-filter-tab {{ $activeStatus === 'open' ? 'is-active' : '' }}" data-complaint-filter="open" role="tab" aria-selected="{{ $activeStatus === 'open' ? 'true' : 'false' }}">Open</button>
                    <button type="button" class="tu-filter-tab {{ $activeStatus === 'reviewed' ? 'is-active' : '' }}" data-complaint-filter="reviewed" role="tab" aria-selected="{{ $activeStatus === 'reviewed' ? 'true' : 'false' }}">Reviewed</button>
                    <button type="button" class="tu-filter-tab {{ $activeStatus === 'closed' ? 'is-active' : '' }}" data-complaint-filter="closed" role="tab" aria-selected="{{ $activeStatus === 'closed' ? 'true' : 'false' }}">Closed</button>
                </div>
            </div>

            <div class="tu-table-wrap tu-scroll">
                <table class="tu-complaints-table" id="tu-complaints-table">
                    <colgroup>
                        <col style="width: 22%;">
                        <col style="width: 30%;">
                        <col style="width: 16%;">
                        <col style="width: 18%;">
                        <col style="width: 14%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Complaint</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            <tr class="tu-complaint-row" data-complaint-status="{{ $complaint->status }}">
                                <td>
                                    <p class="text-sm font-semibold text-slate-900">{{ $complaint->is_anonymous ? 'Anonymous Student' : ($complaint->student?->display_name ?? 'Unknown Student') }}</p>
                                </td>
                                <td>
                                    <p class="text-sm font-semibold text-slate-900">{{ $complaint->title }}</p>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ \Illuminate\Support\Str::limit($complaint->content, 120) }}</p>
                                </td>
                                <td>
                                    <span class="tu-status-pill {{ $complaint->status === 'open' ? 'tu-status-open' : ($complaint->status === 'reviewed' ? 'tu-status-reviewed' : 'tu-status-closed') }}">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </td>
                                <td>
                                    <p class="text-sm text-slate-600">{{ $complaint->created_at->format('M d, Y') }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $complaint->created_at->format('h:i A') }}</p>
                                </td>
                                <td>
                                    <a href="{{ route('chair.complaints.show', $complaint) }}" class="tu-btn-soft tu-btn-soft-blue h-9 px-3 inline-flex items-center text-xs font-semibold">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="tu-complaint-row-empty">
                                <td colspan="5">
                                    <div class="tu-empty-state">
                                        <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                            <i data-lucide="triangle-alert" class="w-6 h-6 tu-text-blue"></i>
                                        </span>
                                        <p>No complaints yet.</p>
                                        <p>Assigned and unassigned complaints will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        @if($complaints->isNotEmpty())
                            <tr id="tu-complaints-filter-empty" class="hidden">
                                <td colspan="5">
                                    <div class="tu-empty-state py-8">
                                        <p>No complaints match this filter.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var root = document.getElementById('tu-complaint-filters');
    if (!root) return;

    var buttons = root.querySelectorAll('[data-complaint-filter]');
    var rows = document.querySelectorAll('#tu-complaints-table tbody tr.tu-complaint-row');
    var emptyRow = document.getElementById('tu-complaints-filter-empty');

    function setActive(filter) {
        buttons.forEach(function (btn) {
            var on = btn.getAttribute('data-complaint-filter') === filter;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    function applyFilter(filter) {
        var visible = 0;
        rows.forEach(function (tr) {
            var st = tr.getAttribute('data-complaint-status') || '';
            var show = filter === 'all' || st === filter;
            tr.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        if (emptyRow) emptyRow.classList.toggle('hidden', visible !== 0);
    }

    var initial = "{{ $activeStatus ?? 'all' }}";
    if (!initial) initial = 'all';
    setActive(initial);
    applyFilter(initial);

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-complaint-filter') || 'all';
            setActive(filter);
            applyFilter(filter);
        });
    });
})();
</script>
@endsection
