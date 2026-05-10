@extends('layouts.app')

@section('title', 'Tutora AI — Exam History')

@section('content')
@php
    $ctxQ = \App\Support\AiExamContext::query($aiCtx);
    $dashboardRoute = $aiCtx === \App\Support\AiExamContext::TUTOR
        ? route('tutor.dashboard')
        : route('student.dashboard');

    if ($aiCtx === \App\Support\AiExamContext::TUTOR) {
        $nav = [
          ['icon'=>'layout-grid','label'=>'Dashboard','route'=>route('tutor.dashboard'),'active'=>request()->routeIs('tutor.dashboard'),'badge'=>null],
          ['icon'=>'book-open','label'=>'Courses','route'=>route('tutor.workspace.courses.index'),'active'=>request()->routeIs('tutor.workspace.courses.*'),'badge'=>null],
          ['icon'=>'users','label'=>'Students','route'=>route('tutor.workspace.students.index'),'active'=>request()->routeIs('tutor.workspace.students.*'),'badge'=>null],
          ['icon'=>'inbox','label'=>'Requests','route'=>route('tutor.requests.index'),'active'=>request()->routeIs('tutor.requests.*'),'badge'=>$data['incomingRequestsCount'] ?? 0],
          ['icon'=>'clock','label'=>'Availability','route'=>route('tutor.availability.index'),'active'=>request()->routeIs('tutor.availability.index'),'badge'=>null],
          ['icon'=>'star-half','label'=>'Feedback','route'=>route('tutor.feedback.courses'),'active'=>request()->routeIs('tutor.feedback.courses'),'badge'=>null],
          ['icon'=>'sparkles','label'=>'Tutora AI','route'=>route('ai.exams.create', $ctxQ),'active'=>request()->routeIs('ai.exams.*'),'badge'=>null],
        ];
    } else {
        $nav = [
            ['icon'=>'layout-grid','label'=>'Dashboard','route'=>route('student.dashboard'),'active'=>request()->routeIs('student.dashboard'),'badge'=>null],
            ['icon'=>'search','label'=>'Openings','route'=>route('student.tutorOpenings.index'),'active'=>request()->routeIs('student.tutorOpenings.*'),'badge'=>$data['tutorOpeningsCount'] ?? 0],
            ['icon'=>'book-open','label'=>'Courses','route'=>route('student.courses.index'),'active'=>request()->routeIs('student.courses.*'),'badge'=>null],
            ['icon'=>'folder-open','label'=>'Sessions','route'=>route('student.workspace.courses.index'),'active'=>request()->routeIs('student.workspace.courses.*'),'badge'=>null],
            ['icon'=>'list-checks','label'=>'Requests','route'=>route('student.tutoringRequests.index'),'active'=>request()->routeIs('student.tutoringRequests.*'),'badge'=>$data['myRequestsCount'] ?? 0],
            ['icon'=>'users','label'=>'Tutors','route'=>route('student.workspace.tutors.index'),'active'=>request()->routeIs('student.workspace.tutors.*'),'badge'=>null],
            ['icon'=>'star','label'=>'Evaluations','route'=>route('student.tutor-evaluations.index'),'active'=>request()->routeIs('student.tutor-evaluations.*'),'badge'=>$data['pendingEvaluations'] ?? 0],
            ['icon'=>'sparkles','label'=>'Tutora AI','route'=>route('ai.exams.create', $ctxQ),'active'=>request()->routeIs('ai.exams.*'),'badge'=>null],
        ];
    }
@endphp

<div class="tu-page-shell ai-exams-index">
    <div id="tu-drawer-backdrop" class="tu-sidebar-backdrop"></div>

    <aside id="tu-drawer" class="tu-sidebar">
        <div class="flex items-center justify-between mb-5">
            <a href="{{ $dashboardRoute }}" class="flex items-center gap-2.5">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center">
                    <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
                </div>
                <span class="text-white font-semibold">Tutora</span>
            </a>

            <button id="tu-drawer-close" type="button"
                    class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition"
                    aria-label="Close menu">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <nav class="flex flex-col gap-1">
            @foreach($nav as $i => $item)
                <a href="{{ $item['route'] }}"
                   class="tu-sidebar-nav tu-in tu-d-{{ $i+1 }} relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
                    @if($item['active'])
                        <span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>
                    @endif
                    <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if(!empty($item['badge']))
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full tu-bg-blue text-white">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </aside>

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Generated Exams</h1>
                    <p class="tu-subtitle">Review your previously generated AI practice exams.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('ai.exams.create', $ctxQ) }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-ai-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="file-text" class="w-4 h-4 tu-text-blue"></i>
            </span>

            <div class="tu-stat-copy">
                <p>Total Exams</p>
                <p>{{ $exams->count() }}</p>
            </div>

            <div class="tu-ai-stat-action">
                <a href="{{ route('ai.exams.create', $ctxQ) }}" class="ai-generate-btn">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Generate New Exam
                </a>
            </div>
        </div>

        <div class="tu-card tu-ai-list-card tu-in tu-d-6 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="clock-3" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Exam History</h2>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4">
                @if ($exams->count() === 0)
                    <div class="tu-empty-state py-8">
                        <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                            <i data-lucide="file-x" class="w-7 h-7 tu-text-blue"></i>
                        </span>
                        <p>No exams yet</p>
                        <p>You have not generated any AI exams yet.</p>
                    </div>
                @else
                    <div class="ai-exams-grid">
                        @foreach ($exams as $exam)
                            <div class="tu-card ai-exam-card">
                                <div>
                                    <h3 class="ai-exam-topic">{{ $exam->topic }}</h3>

                                    <div class="ai-meta">
                                        {{ ucfirst(str_replace('_', ' ', $exam->question_type)) }} ·
                                        {{ ucfirst($exam->difficulty) }} ·
                                        {{ $exam->question_count }} questions
                                    </div>

                                    <div class="ai-meta ai-meta-muted">
                                        Generated {{ $exam->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                <a href="{{ route('ai.exams.show', array_merge(['aiGeneratedExam' => $exam], $ctxQ)) }}" class="ai-view-btn">
                                    View Exam
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="ai-pagination">
                        {{ $exams->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection