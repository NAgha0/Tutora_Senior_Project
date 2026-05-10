@extends('layouts.app')

@section('title', 'Grade analytics — Tutora')

@section('content')
@php
$avgPctByCourse = \App\Support\ProgressionDisplay::averageProgressionPercentByCourseIds($courses->pluck('id'));
$courseProgressChartLabels = $courses
    ->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? ''))))
    ->pluck('code')
    ->values();
$courseProgressChartValues = $courses
    ->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? ''))))
    ->map(fn ($course) => (float) ($avgPctByCourse[$course->id] ?? 0))
    ->values();
@endphp

<style>
  .chair-grade-analytics-index.tu-page-shell { background: #f3f4f6; }
  .chair-grade-analytics-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }
  .chair-grade-analytics-index .tu-main-shell .tu-card.tu-analytics-banner { border: 3px solid var(--blue-300); }
  .chair-grade-analytics-index .tu-main-shell .tu-card.tu-analytics-banner:hover { border-color: var(--blue-400); }
  .chair-grade-analytics-index .tu-main-shell .tu-card.tu-analytics-list-card,
  .chair-grade-analytics-index .tu-main-shell .tu-card.tu-analytics-list-card:hover { border: none; }
  .chair-grade-analytics-index .tu-analytics-banner.tu-stat-card {
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 12px;
    align-items: center;
    gap: 12px 16px;
  }
  .chair-grade-analytics-index .tu-meta { font-size: 12px; color: var(--ink-2); line-height: 1.45; }
  .chair-grade-analytics-index .tu-stat-pill {
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 999px; padding: 7px 12px;
    font-size: 12px; font-weight: 700; border: 1px solid #bfdbfe;
    background: var(--blue-50); color: var(--blue);
  }
  .chair-grade-analytics-index .tu-table { width: 100%; border-collapse: collapse; }
  .chair-grade-analytics-index .tu-table-shell {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: auto;
    max-height: 26rem;
    background: #fff;
  }
  .chair-grade-analytics-index .tu-table { min-width: 760px; }
  .chair-grade-analytics-index .tu-table th {
    position: sticky;
    top: 0;
    z-index: 1;
    background: #f8fafc;
    font-size: 11px; color: var(--ink-3); text-transform: uppercase;
    letter-spacing: .06em; font-weight: 700; padding: 11px 10px; border-bottom: 1px solid #e2e8f0;
  }
  .chair-grade-analytics-index .tu-table td {
    padding: 12px 10px; border-bottom: 1px solid #eef2f7; font-size: 13px; color: var(--ink);
  }
  .chair-grade-analytics-index .tu-table tbody tr:hover { background: #f8fafc; }
  .chair-grade-analytics-index .tu-table tr:last-child td { border-bottom: none; }
  .chair-grade-analytics-index .tu-link-chip {
    display: inline-flex; align-items: center; gap: 6px;
    min-height: 34px; padding: 0 14px; border-radius: 999px;
    border: 1px solid #bfdbfe; background: var(--blue-50); color: var(--blue);
    font-size: 12px; font-weight: 700; text-decoration: none;
  }
  .chair-grade-analytics-index .tu-link-chip:hover { background: var(--blue-100); color: var(--blue-600); }
  .chair-grade-analytics-index .tu-btn-soft-logout-blue {
    background: #2563eb;
    color: #ffffff;
    border: 1px solid #1d4ed8;
  }
  .chair-grade-analytics-index .tu-btn-soft-logout-blue:hover {
    background: #1d4ed8;
    color: #fff;
    box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
  }
  .chair-grade-analytics-index .analytics-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 12px;
  }
  .chair-grade-analytics-index .analytics-kpi-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    padding: 12px 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }
  .chair-grade-analytics-index .analytics-kpi-label { font-size: 11px; color: #64748b; margin-bottom: 2px; }
  .chair-grade-analytics-index .analytics-kpi-value { font-size: 30px; line-height: 1; font-weight: 800; color: #0f172a; }
  .chair-grade-analytics-index .analytics-export-btn {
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
  .chair-grade-analytics-index .analytics-export-btn:hover {
    transform: translateY(-1px);
    background: #dbeafe;
    border-color: #93c5fd;
    color: #1e40af;
    box-shadow: 0 8px 18px -14px rgba(30, 64, 175, .35);
  }
  .chair-grade-analytics-index .analytics-apply-btn {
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
  .chair-grade-analytics-index .analytics-apply-btn:hover {
    transform: translateY(-1px);
    background: #1d4ed8;
    border-color: #1e40af;
    box-shadow: 0 8px 18px -14px rgba(30, 58, 138, .45);
  }
  @media (max-width: 1024px) {
    .chair-grade-analytics-index .analytics-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 640px) {
    .chair-grade-analytics-index .analytics-kpi-grid { grid-template-columns: minmax(0, 1fr); }
  }
</style>

<div class="tu-page-shell chair-grade-analytics-index">
  @include('chair.partials.sidebar')

  <main class="tu-main-shell">
    <div class="tu-topbar tu-in tu-d-1">
      <div class="tu-header-group">
        <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div class="min-w-0">
          <h1 class="tu-title">Grade Analytics</h1>
          <p class="tu-subtitle">
            Aggregated summaries for your department
            @if($department) ({{ $department->name }}) @endif.
            Individual numeric scores are not shown.
          </p>
        </div>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('chair.analytics.index') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
        </a>
        <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
        </a>
      </div>
    </div>

    <div class="tu-card tu-in tu-d-2 p-4 mb-3">
      <div class="flex flex-wrap items-end justify-between gap-2">
        <form method="GET" class="flex flex-wrap items-end gap-2">
          <label class="text-xs font-semibold text-slate-600">
            Month
            <select name="month" class="mt-1 rounded-lg border border-slate-200 px-3 py-2 text-sm">
              @foreach(($monthOptions ?? []) as $value => $label)
                <option value="{{ $value }}" @selected(($selectedMonth ?? '') === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </label>
          <button type="submit" class="analytics-apply-btn">Apply</button>
        </form>
        <div class="flex flex-wrap items-center gap-2">
        <input id="grade-search-input" type="text" placeholder="Search course..." class="px-3 py-2 border rounded-lg text-sm">
        <button id="grade-export-csv" type="button" class="analytics-export-btn">Export CSV</button>
        <button id="grade-export-png" type="button" class="analytics-export-btn">Export PNG</button>
        <button id="grade-export-pdf" type="button" class="analytics-export-btn">Export PDF</button>
        </div>
      </div>
    </div>

    @if($courses->isEmpty())
      <div class="tu-card tu-in tu-d-2 p-6 text-sm text-slate-500">No courses in this department yet.</div>
    @elseif($overall)
      <div class="analytics-kpi-grid tu-in tu-d-2">
        <div class="analytics-kpi-card"><p class="analytics-kpi-label">Courses</p><p class="analytics-kpi-value">{{ $courses->count() }}</p></div>
        <div class="analytics-kpi-card"><p class="analytics-kpi-label">Students Improved</p><p class="analytics-kpi-value">{{ $overall['pct_improved'] !== null ? $overall['pct_improved'].'%' : '—' }}</p></div>
        <div class="analytics-kpi-card"><p class="analytics-kpi-label">A-Range Finals</p><p class="analytics-kpi-value">{{ $aRangePercent !== null ? $aRangePercent.'%' : '—' }}</p></div>
        <div class="analytics-kpi-card"><p class="analytics-kpi-label">Measured Students</p><p class="analytics-kpi-value">{{ $overall['students_with_progression'] ?? 0 }}</p></div>
      </div>

      <div class="tu-card tu-analytics-list-card tu-in tu-d-3 p-4 mb-3">
        <h2 class="text-sm font-semibold text-[var(--ink)]">Course progression chart</h2>
        <p class="tu-meta mb-3">Average progression percentage per course in your department.</p>
        <div id="grade-progress-chart-empty" class="hidden text-sm text-slate-500">No chart data available.</div>
        <div id="grade-progress-chart" class="min-h-[300px]"></div>
      </div>

      <div class="tu-card tu-analytics-list-card tu-in tu-d-3 p-4 mb-3">
        <div class="flex items-center justify-between gap-3 mb-3">
          <div>
            <h2 class="text-sm font-semibold text-[var(--ink)]">Average progression by course</h2>
            <p class="tu-meta">Mean per-student progression % from baseline exam/midterm to later assessment.</p>
          </div>
        </div>
        <div class="tu-table-shell tu-scroll">
          <table class="tu-table">
            <thead>
              <tr>
                <th class="text-left">Course</th>
                <th class="text-left">Avg progression (%)</th>
                <th class="text-left">Records</th>
                <th class="text-left">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                @php $row = $byCourse->get($course->id); @endphp
                <tr class="grade-course-row" data-search="{{ strtolower(trim(($course->code ?? '').' '.($course->title ?? ''))) }}">
                  <td>
                    <div class="font-semibold">{{ $course->code }}</div>
                    <div class="tu-meta">{{ $course->title }}</div>
                  </td>
                  <td>{{ \App\Support\ProgressionDisplay::formatAverageProgressionPercent($avgPctByCourse[$course->id] ?? null) ?? '—' }}</td>
                  <td>{{ $row?->grade_rows ?? 0 }}</td>
                  <td class="text-left">
                    <a href="{{ route('chair.gradeAnalytics.course', $course) }}" class="tu-link-chip">
                      View details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="tu-card tu-analytics-list-card tu-in tu-d-4 p-4">
        <div class="mb-3">
          <h2 class="text-sm font-semibold text-[var(--ink)]">Final letter distribution</h2>
          <p class="tu-meta">Counts of submitted final letter grades (department aggregate).</p>
        </div>
        @if($gradeDistribution->isEmpty())
          <div class="text-sm text-slate-500">No letter grades submitted yet.</div>
        @else
          <div class="tu-table-shell tu-scroll">
            <table class="tu-table">
              <thead>
                <tr>
                  <th class="text-left">Grade</th>
                  <th class="text-left">Count</th>
                </tr>
              </thead>
              <tbody>
                @foreach($gradeDistribution as $row)
                  <tr>
                    <td class="font-semibold">{{ $row->final_letter_grade }}</td>
                    <td>{{ $row->c }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    @endif
  </main>
</div>
@endsection

@section('scripts')
<script>
(function () {
  var drawer = document.getElementById('tu-drawer');
  var backdrop = document.getElementById('tu-drawer-backdrop');
  var openBtn = document.getElementById('tu-drawer-open');
  var closeBtn = document.getElementById('tu-drawer-close');
  if (!drawer || !backdrop || !openBtn || !closeBtn) return;

  function setDrawer(open) {
    drawer.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
  }

  openBtn.addEventListener('click', function () { setDrawer(true); });
  closeBtn.addEventListener('click', function () { setDrawer(false); });
  backdrop.addEventListener('click', function () { setDrawer(false); });
})();

(function () {
  var labels = @json($courseProgressChartLabels);
  var values = @json($courseProgressChartValues);
  var chart = null;

  function toCsv() {
    var lines = ['Course,Average progression (%)'];
    var rows = document.querySelectorAll('.tu-table tbody tr');
    rows.forEach(function (row) {
      var cells = row.querySelectorAll('td');
      if (cells.length >= 2) {
        var courseCode = (cells[0].querySelector('.font-semibold')?.textContent || '').trim().replace(/,/g, ' ');
        var avg = (cells[1].textContent || '').trim().replace(/,/g, ' ');
        lines.push(courseCode + ',' + avg);
      }
    });
    var blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'grade-progression.csv';
    link.click();
  }

  function ensureApex() {
    if (typeof window.ApexCharts !== 'undefined') return Promise.resolve(true);
    return new Promise(function (resolve, reject) {
      var script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/apexcharts';
      script.onload = function () { resolve(true); };
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }

  ensureApex().then(function () {
    if (!labels.length) {
      document.getElementById('grade-progress-chart-empty')?.classList.remove('hidden');
      return;
    }
    chart = new ApexCharts(document.querySelector('#grade-progress-chart'), {
      chart: { type: 'bar', height: 300, toolbar: { show: false } },
      series: [{ name: 'Avg progression %', data: values }],
      xaxis: { categories: labels },
      colors: ['#7c3aed'],
    });
    chart.render();
  }).catch(function () {
    document.getElementById('grade-progress-chart-empty')?.classList.remove('hidden');
  });

  document.getElementById('grade-export-csv')?.addEventListener('click', toCsv);
  document.getElementById('grade-search-input')?.addEventListener('input', function () {
    var q = (this.value || '').toLowerCase().trim();
    document.querySelectorAll('.grade-course-row').forEach(function (row) {
      row.classList.toggle('hidden', q !== '' && !(row.dataset.search || '').includes(q));
    });
  });
  function downloadDataUri(imgURI, filename) {
    var link = document.createElement('a');
    link.href = imgURI;
    link.download = filename;
    link.click();
  }

  document.getElementById('grade-export-pdf')?.addEventListener('click', function () { window.print(); });
  document.getElementById('grade-export-png')?.addEventListener('click', async function () {
    await ensureApex();
    var exportChart = chart;
    var stubHost = null;
    if (!exportChart) {
      stubHost = document.createElement('div');
      stubHost.style.cssText = 'position:fixed;left:-12000px;top:0;width:800px;height:320px;pointer-events:none';
      document.body.appendChild(stubHost);
      exportChart = new ApexCharts(stubHost, {
        chart: { type: 'bar', height: 300, toolbar: { show: false } },
        series: [{ name: 'Avg progression %', data: [0] }],
        xaxis: { categories: ['No progression data yet'] },
        colors: ['#7c3aed'],
        title: { text: 'Course progression (partial or empty)', align: 'center', style: { fontSize: '13px' } },
      });
      await exportChart.render();
    }
    var data = await exportChart.dataURI();
    downloadDataUri(data.imgURI, 'grade-progression-chart.png');
    if (stubHost) {
      exportChart.destroy();
      stubHost.remove();
    }
  });
})();
</script>
@endsection
