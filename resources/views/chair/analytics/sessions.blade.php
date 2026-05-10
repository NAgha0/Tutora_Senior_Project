@extends('layouts.app')

@section('title', 'Sessions Analytics — Tutora')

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
  .analytics-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .analytics-kpi-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    padding: 12px 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }
  .analytics-kpi-label { font-size: 11px; color: #64748b; margin-bottom: 2px; }
  .analytics-kpi-value { font-size: 30px; line-height: 1; font-weight: 800; color: #0f172a; }
  @media (max-width: 1024px) {
    .analytics-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 640px) {
    .analytics-kpi-grid { grid-template-columns: minmax(0, 1fr); }
  }
</style>

@section('content')
<div class="tu-page-shell">
    @include('chair.partials.sidebar')
    <main class="tu-main-shell bg-bg-main rounded-2xl">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="tu-title">Sessions Analytics</h1>
                    <p class="tu-subtitle">Demand trends and session outcomes for {{ $monthLabel }}.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('chair.analytics.index', ['month' => $selectedMonth]) }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-in tu-d-2 pb-8">
        <div class="tu-card p-4 mb-4">
            <div class="flex flex-wrap gap-2 items-end justify-between">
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
                <div class="flex flex-wrap gap-2">
                    <input id="search-input" type="text" placeholder="Search day..." class="px-3 py-2 border rounded-lg text-sm">
                    <button id="export-csv" type="button" class="analytics-export-btn">Export CSV</button>
                    <button id="export-pdf" type="button" class="analytics-export-btn">Export PDF</button>
                    <button id="export-png" type="button" class="analytics-export-btn">Export PNG</button>
                </div>
            </div>
        </div>

        <div class="analytics-kpi-grid mb-4">
            <div class="analytics-kpi-card"><p class="analytics-kpi-label">Requests</p><p class="analytics-kpi-value">{{ $requestsCount }}</p></div>
            <div class="analytics-kpi-card"><p class="analytics-kpi-label">Sessions</p><p class="analytics-kpi-value">{{ $sessionsCount }}</p></div>
            <div class="analytics-kpi-card"><p class="analytics-kpi-label">Completed Sessions</p><p class="analytics-kpi-value">{{ $completedCount }}</p></div>
            <div class="analytics-kpi-card"><p class="analytics-kpi-label">Cancelled Sessions</p><p class="analytics-kpi-value">{{ $cancelledCount }}</p></div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div class="tu-card p-4">
                <h2 class="text-sm font-semibold mb-2">Requests vs Sessions Trend</h2>
                <p class="mb-2 text-xs text-slate-500">Compares demand flow to completed/cancelled execution over time.</p>
                <div id="sessions-chart-empty" class="text-sm text-slate-500 hidden">No session/request trend data in this filter range.</div>
                <div id="sessions-chart" class="min-h-[260px]"></div>
            </div>
            <div class="tu-card p-4">
                <h2 class="text-sm font-semibold mb-2">Online vs In-Person Sessions</h2>
                <div id="mode-chart-empty" class="text-sm text-slate-500 hidden">No session mode data available.</div>
                <div id="mode-chart" class="min-h-[260px]"></div>
            </div>
        </div>

        <div class="tu-card p-4">
            <div class="analytics-table-shell tu-scroll">
                <table class="analytics-table" id="sessions-table">
                    <thead><tr><th>Date</th><th>Requests</th><th>Sessions</th><th>Completed</th><th>Cancelled</th></tr></thead>
                    <tbody>
                        @forelse($rows as $row)
                            <tr class="analytics-row" data-search="{{ strtolower((string) $row['date']) }}">
                                <td class="font-semibold text-slate-900">{{ $row['date'] }}</td>
                                <td>{{ $row['requests'] }}</td>
                                <td>{{ $row['sessions'] }}</td>
                                <td>{{ $row['completed'] }}</td>
                                <td>{{ $row['cancelled'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-slate-500">No records found for this filter combination.</td></tr>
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

    const chartData = @json($chart);
    const searchInput = document.getElementById('search-input');
    let mainChart = null;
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

    ensureApex().then((ok) => {
        if (!ok) {
            document.getElementById('sessions-chart-empty')?.classList.remove('hidden');
            document.getElementById('mode-chart-empty')?.classList.remove('hidden');
            return;
        }
        if ((chartData.labels || []).length) {
            mainChart = new ApexCharts(document.querySelector('#sessions-chart'), {
            chart: { type: 'line', height: 260, toolbar: { show: false } },
            stroke: { width: [2, 2, 2, 2] },
            colors: ['#2563eb', '#7c3aed', '#f59e0b', '#e11d48'],
            series: [
                { name: 'Requests', data: chartData.requests || [] },
                { name: 'Sessions', data: chartData.sessions || [] },
                { name: 'Completed', data: chartData.completed || [] },
                { name: 'Cancelled', data: chartData.cancelled || [] }
            ],
            xaxis: { categories: chartData.labels || [] }
            });
            mainChart.render();
        } else {
            document.getElementById('sessions-chart-empty')?.classList.remove('hidden');
        }
        if ((chartData.mode_values || []).some((v) => Number(v) > 0)) {
            new ApexCharts(document.querySelector('#mode-chart'), {
                chart: { type: 'donut', height: 260 },
                labels: chartData.mode_labels || [],
                series: chartData.mode_values || [],
                colors: ['#0ea5e9', '#f97316']
            }).render();
        } else {
            document.getElementById('mode-chart-empty')?.classList.remove('hidden');
        }
    }).catch(() => {
        document.getElementById('sessions-chart-empty')?.classList.remove('hidden');
        document.getElementById('mode-chart-empty')?.classList.remove('hidden');
    });
    document.getElementById('export-csv')?.addEventListener('click', () => {
        const lines = ['Date,Requests,Sessions,Completed,Cancelled'];
        document.querySelectorAll('#sessions-table tbody tr').forEach((r) => {
            const tds = r.querySelectorAll('td');
            if (tds.length === 5) {
                lines.push(Array.from(tds).map((td) => td.innerText.trim().replace(/,/g, ' ')).join(','));
            }
        });
        const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'sessions-analytics.csv'; a.click();
    });
    document.getElementById('export-pdf')?.addEventListener('click', () => window.print());
    searchInput?.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase().trim();
        document.querySelectorAll('#sessions-table .analytics-row').forEach((row) => {
            row.classList.toggle('hidden', q !== '' && !(row.dataset.search || '').includes(q));
        });
    });
    const downloadDataUri = (imgURI, filename) => {
        const a = document.createElement('a');
        a.href = imgURI;
        a.download = filename;
        a.click();
    };

    document.getElementById('export-png')?.addEventListener('click', async () => {
        await ensureApex();
        let exportChart = mainChart;
        let stubHost = null;
        if (!exportChart) {
            stubHost = document.createElement('div');
            stubHost.style.cssText = 'position:fixed;left:-12000px;top:0;width:800px;height:280px;pointer-events:none';
            document.body.appendChild(stubHost);
            exportChart = new ApexCharts(stubHost, {
                chart: { type: 'line', height: 260, toolbar: { show: false } },
                stroke: { width: [2, 2, 2, 2] },
                colors: ['#2563eb', '#7c3aed', '#f59e0b', '#e11d48'],
                series: [
                    { name: 'Requests', data: [0] },
                    { name: 'Sessions', data: [0] },
                    { name: 'Completed', data: [0] },
                    { name: 'Cancelled', data: [0] },
                ],
                xaxis: { categories: ['No activity yet'] },
                title: { text: '{{ $monthLabel }} — sessions (partial or empty)', align: 'center', style: { fontSize: '13px' } },
            });
            await exportChart.render();
        }
        const { imgURI } = await exportChart.dataURI();
        downloadDataUri(imgURI, 'sessions-analytics-chart.png');
        if (stubHost) {
            exportChart.destroy();
            stubHost.remove();
        }
    });
})();
</script>
@endsection
