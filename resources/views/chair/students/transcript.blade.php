@extends('layouts.app')

@section('title', 'Student Transcript — Tutora')

@section('content')
@php
$semesterOrder = [
        'Spring' => 1,
        'Fall' => 2,
    ];

    $sortedTranscripts = $transcripts->sortBy(function ($transcript) use ($semesterOrder) {
        return sprintf(
            '%04d-%02d-%s',
            $transcript->year,
            $semesterOrder[$transcript->sem] ?? 99,
            $transcript->course->code ?? '',
        );
    });

    $groupedTranscripts = $sortedTranscripts->groupBy(function ($transcript) {
        return $transcript->sem . '|' . $transcript->year;
    });
@endphp

<style>
    .chair-student-transcript.tu-page-shell {
        background: #f3f4f6;
    }

    .chair-student-transcript .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, 0.78);
        --ink-3: rgba(15, 23, 42, 0.52);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

    .chair-student-transcript .tu-btn-soft-logout-blue {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #1d4ed8;
    }

    .chair-student-transcript .tu-btn-soft-logout-blue:hover {
        background: #1d4ed8;
        color: #fff;
        box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
    }

    .chair-student-transcript .tu-transcript-card.tu-card {
        border: 3px solid var(--blue-300);
    }

    .chair-student-transcript .tu-transcript-meta {
        border-bottom: 1px solid #e2e8f0;
    }

    .chair-student-transcript .tu-student-summary .label {
        font-size: 0.72rem;
        color: var(--ink-3);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
    }

    .chair-student-transcript .tu-student-summary .value {
        font-weight: 700;
        color: var(--ink);
        font-size: 0.98rem;
    }

    .chair-student-transcript .tu-student-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        width: 100%;
    }

    .chair-student-transcript .tu-student-summary-grid > div:nth-child(1) {
        text-align: left;
    }

    .chair-student-transcript .tu-student-summary-grid > div:nth-child(2) {
        text-align: center;
    }

    .chair-student-transcript .tu-student-summary-grid > div:nth-child(3) {
        text-align: right;
    }

    .chair-student-transcript .tu-semester-block + .tu-semester-block {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #edf2f7;
    }

    .chair-student-transcript .tu-semester-title {
        font-family: "Courier New", Courier, monospace;
        font-weight: 700;
        font-size: 1.4rem;
        letter-spacing: 0.02em;
        color: var(--ink);
        text-transform: uppercase;
        margin-bottom: 1rem;
    }

    .chair-student-transcript .tu-transcript-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-family: "Courier New", Courier, monospace;
        color: var(--ink);
    }

    .chair-student-transcript .tu-transcript-table td {
        padding: 0.12rem 0;
        vertical-align: top;
        font-size: 1.03rem;
        line-height: 1.3;
    }

    .chair-student-transcript .col-code-prefix {
        width: 70px;
        padding-right: 0;
    }

    .chair-student-transcript .col-code-number {
        width: 70px;
        padding-right: 1.25rem;
    }

    .chair-student-transcript .col-title {
        width: auto;
        padding-right: 1.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chair-student-transcript .col-credits {
        width: 45px;
        text-align: right;
        padding-right: 1.25rem;
    }

    .chair-student-transcript .col-grade {
        width: 55px;
        text-align: right;
    }

    .chair-student-transcript .tu-no-records {
        color: var(--ink-2);
        text-align: center;
        padding: 2rem 0;
    }
</style>

<div class="tu-page-shell chair-student-transcript">
    @include('chair.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button
                    id="tu-drawer-open"
                    class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                    type="button"
                    aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Student Transcript</h1>
                    <p class="tu-subtitle">Review transcript details and semester records.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ url()->previous() }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-card tu-transcript-card tu-in tu-d-2">
            <div class="tu-transcript-meta p-4">
                <div class="tu-student-summary tu-student-summary-grid">
                    <div>
                        <div class="label">Student Name</div>
                        <div class="value">{{ $student->name }} {{ $student->last_name ?? '' }}</div>
                    </div>
                    <div>
                        <div class="label">NDU ID</div>
                        <div class="value">{{ $student->ndu_no ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="label">Total Courses</div>
                        <div class="value">{{ $transcripts->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="p-4">
                @forelse($groupedTranscripts as $groupKey => $semesterTranscripts)
                    @php
                        [$sem, $year] = explode('|', $groupKey);
                    @endphp

                    <div class="tu-semester-block">
                        <div class="tu-semester-title">{{ strtoupper($sem) }} SEMESTER {{ $year }}</div>

                        <table class="tu-transcript-table">
                            <colgroup>
                                <col style="width: 70px;">
                                <col style="width: 70px;">
                                <col>
                                <col style="width: 45px;">
                                <col style="width: 55px;">
                            </colgroup>
                            <tbody>
                                @foreach ($semesterTranscripts as $transcript)
                                    @php
                                        $code = $transcript->course->code ?? '-';
                                        preg_match('/^([A-Z]+)(\d+)$/', $code, $matches);
                                        $codePrefix = $matches[1] ?? $code;
                                        $codeNumber = $matches[2] ?? '';
                                    @endphp
                                    <tr>
                                        <td class="col-code-prefix">{{ $codePrefix }}</td>
                                        <td class="col-code-number">{{ $codeNumber }}</td>
                                        <td class="col-title">{{ strtoupper($transcript->course->title ?? '-') }}</td>
                                        <td class="col-credits">{{ $transcript->course_credits }}</td>
                                        <td class="col-grade">{{ strtoupper($transcript->course_grade) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @empty
                    <div class="tu-no-records">
                        No transcript records found.
                    </div>
                @endforelse
            </div>
        </div>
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
</script>
@endsection
