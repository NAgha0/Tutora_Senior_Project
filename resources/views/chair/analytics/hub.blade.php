@extends('layouts.app')

@section('title', 'Overview Analytics — Tutora')

<style>
  .tu-btn-soft-logout-blue {
    background: #2563eb;
    color: #ffffff;
    border: 1px solid #1d4ed8;
  }
  .tu-btn-soft-logout-blue:hover {
    background: #1d4ed8;
    color: #fff;
    box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
  }
  .analytics-table-shell {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: auto;
    max-height: 28rem;
    background: #fff;
  }
  .analytics-table {
    width: 100%;
    min-width: 760px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
    color: #334155;
  }
  .analytics-table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 11px 12px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #64748b;
    text-align: left;
  }
  .analytics-table tbody td {
    padding: 12px;
    border-bottom: 1px solid #eef2f7;
    vertical-align: middle;
  }
  .analytics-table tbody tr:hover {
    background: #f8fafc;
  }
  .analytics-table tbody tr:last-child td {
    border-bottom: 0;
  }
  .analytics-export-btn {
    min-height: 34px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid #dbeafe;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: 700;
    transition: transform .18s ease, background-color .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease;
  }
  .analytics-export-btn:hover {
    transform: translateY(-1px);
    background: #dbeafe;
    border-color: #93c5fd;
    color: #1e40af;
    box-shadow: 0 8px 18px -14px rgba(30, 64, 175, .35);
  }
  .analytics-apply-btn {
    min-height: 34px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid #1d4ed8;
    background: #2563eb;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    transition: transform .18s ease, background-color .18s ease, border-color .18s ease, box-shadow .18s ease;
  }
  .analytics-apply-btn:hover {
    transform: translateY(-1px);
    background: #1d4ed8;
    border-color: #1e40af;
    box-shadow: 0 8px 18px -14px rgba(30, 58, 138, .45);
  }
</style>

@section('content')
<div class="tu-page-shell">
    @include('chair.partials.sidebar')
    <main class="tu-main-shell flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl bg-slate-100 text-slate-900">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-[var(--color-sidebar-navy)] shadow-sm transition hover:border-slate-300 hover:bg-slate-50" aria-label="Open menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="tu-title">Overview Analytics</h1>
                    <p class="tu-subtitle">{{ $department?->name ?? 'Department' }} summary for {{ $monthLabel }}.</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('chair.analytics.index', ['month' => $selectedMonth]) }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-in tu-d-2 space-y-4 pb-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <form method="GET" class="flex flex-wrap items-end gap-2">
                        <label class="text-xs font-semibold text-slate-600">
                            Month
                            <select name="month" class="mt-1 rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                @foreach($monthOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($selectedMonth === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button type="submit" class="analytics-apply-btn">Apply</button>
                    </form>
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="search-input" type="text" placeholder="Search day..." class="px-3 py-2 border rounded-lg text-sm">
                        <button id="export-csv" type="button" class="analytics-export-btn">Export CSV</button>
                        <button id="export-png" type="button" class="analytics-export-btn">Export PNG</button>
                        <button id="export-pdf" type="button" class="analytics-export-btn">Export PDF</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs text-slate-500">Courses</p><p class="mt-1 text-2xl font-semibold">{{ $coursesCount }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs text-slate-500">Tutors</p><p class="mt-1 text-2xl font-semibold">{{ $tutorsCount }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs text-slate-500">Requests</p><p class="mt-1 text-2xl font-semibold">{{ $requestsCount }}</p></div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs text-slate-500">Completed Sessions</p><p class="mt-1 text-2xl font-semibold">{{ $completedCount }}</p></div>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-[2fr_1fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Monthly trend</h2>
                    <p class="mb-3 text-xs text-slate-500">Requests, sessions, completed, and cancelled over time.</p>
                    <div id="overview-chart-empty" class="hidden text-sm text-slate-500">No chart data for this month.</div>
                    <div id="overview-chart" class="min-h-[300px]"></div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Quick analysis</h2>
                    <ul class="mt-3 space-y-2 text-xs text-slate-600">
                        <li>Active courses: <span class="font-semibold text-slate-900">{{ $activeCoursesCount }}</span></li>
                        <li>Inactive courses: <span class="font-semibold text-slate-900">{{ $inactiveCoursesCount }}</span></li>
                        <li>Cancelled sessions: <span class="font-semibold text-slate-900">{{ $cancelledCount }}</span></li>
                        <li>Request completion ratio:
                            <span class="font-semibold text-slate-900">{{ $requestsCount > 0 ? round(($completedCount / $requestsCount) * 100, 1) : 0 }}%</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Daily activity table</h2>
                <div class="analytics-table-shell tu-scroll">
                    <table id="overview-table" class="analytics-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Requests</th>
                                <th>Sessions</th>
                                <th>Completed</th>
                                <th>Cancelled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sessionsRows as $row)
                                <tr>
                                    <td class="font-semibold text-slate-900">{{ $row['date'] }}</td>
                                    <td>{{ $row['requests'] }}</td>
                                    <td>{{ $row['sessions'] }}</td>
                                    <td>{{ $row['completed'] }}</td>
                                    <td>{{ $row['cancelled'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-slate-500">No data available.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
(() => {
    const drawer = document.getElementById('tu-drawer');
    const backdrop = document.getElementById('tu-drawer-backdrop');
    const openBtn = document.getElementById('tu-drawer-open');
    const closeBtn = document.getElementById('tu-drawer-close');
    if (drawer && backdrop && openBtn && closeBtn) {
        const setDrawer = (open) => {
            drawer.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
        };
        openBtn.addEventListener('click', () => setDrawer(true));
        closeBtn.addEventListener('click', () => setDrawer(false));
        backdrop.addEventListener('click', () => setDrawer(false));
    }

    const trend = @json($charts['sessions'] ?? []);
    const searchInput = document.getElementById('search-input');
    const ensureApex = async () => {
        if (typeof window.ApexCharts !== 'undefined') return true;
        await new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/apexcharts';
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
        return typeof window.ApexCharts !== 'undefined';
    };

    let chart = null;
    ensureApex().then((ok) => {
        if (!ok || !(trend.labels || []).length) {
            document.getElementById('overview-chart-empty')?.classList.remove('hidden');
            return;
        }
        chart = new ApexCharts(document.querySelector('#overview-chart'), {
            chart: { type: 'line', height: 300, toolbar: { show: false } },
            stroke: { width: [2, 2, 2, 2] },
            colors: ['#2563eb', '#7c3aed', '#f59e0b', '#e11d48'],
            series: [
                { name: 'Requests', data: trend.requests || [] },
                { name: 'Sessions', data: trend.sessions || [] },
                { name: 'Completed', data: trend.completed || [] },
                { name: 'Cancelled', data: trend.cancelled || [] },
            ],
            xaxis: { categories: trend.labels || [] },
        });
        chart.render();
    }).catch(() => {
        document.getElementById('overview-chart-empty')?.classList.remove('hidden');
    });

    const downloadDataUri = (imgURI, filename) => {
        const link = document.createElement('a');
        link.href = imgURI;
        link.download = filename;
        link.click();
    };

    document.getElementById('export-pdf')?.addEventListener('click', () => window.print());
    searchInput?.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase().trim();
        document.querySelectorAll('#overview-table tbody tr').forEach((row) => {
            const text = (row.textContent || '').toLowerCase();
            row.classList.toggle('hidden', q !== '' && !text.includes(q));
        });
    });
    document.getElementById('export-png')?.addEventListener('click', async () => {
        await ensureApex();
        let exportChart = chart;
        let stubHost = null;
        if (!exportChart) {
            stubHost = document.createElement('div');
            stubHost.style.cssText = 'position:fixed;left:-12000px;top:0;width:800px;height:320px;pointer-events:none';
            document.body.appendChild(stubHost);
            exportChart = new ApexCharts(stubHost, {
                chart: { type: 'line', height: 300, toolbar: { show: false } },
                stroke: { width: [2, 2, 2, 2] },
                colors: ['#2563eb', '#7c3aed', '#f59e0b', '#e11d48'],
                series: [
                    { name: 'Requests', data: [0] },
                    { name: 'Sessions', data: [0] },
                    { name: 'Completed', data: [0] },
                    { name: 'Cancelled', data: [0] },
                ],
                xaxis: { categories: ['No activity yet'] },
                title: { text: '{{ $monthLabel }} — monthly trend (partial or empty)', align: 'center', style: { fontSize: '13px' } },
            });
            await exportChart.render();
        }
        const data = await exportChart.dataURI();
        downloadDataUri(data.imgURI, `overview-{{ $selectedMonth }}.png`);
        if (stubHost) {
            exportChart.destroy();
            stubHost.remove();
        }
    });
    document.getElementById('export-csv')?.addEventListener('click', () => {
        const lines = ['Date,Requests,Sessions,Completed,Cancelled'];
        document.querySelectorAll('#overview-table tbody tr').forEach((row) => {
            const cells = row.querySelectorAll('td');
            if (cells.length !== 5) return;
            lines.push(Array.from(cells).map((c) => (c.textContent || '').trim().replace(/,/g, ' ')).join(','));
        });
        const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `overview-{{ $selectedMonth }}.csv`;
        link.click();
    });
})();
</script>
@endsection
