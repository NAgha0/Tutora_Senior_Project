@extends('layouts.app')

@section('title', 'Tutora AI — View Exam')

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

<div class="tu-page-shell ai-exam-show">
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
                    <h1 class="tu-title">{{ $payload['title'] ?? 'Generated Exam' }}</h1>
                    <p class="tu-subtitle">Review the generated practice exam and its answers.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('ai.exams.index', $ctxQ) }}"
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
                <p>Topic</p>
                <p>{{ $exam->topic }}</p>
            </div>

            <span class="ai-meta-pill">
                <i data-lucide="list-checks" class="w-4 h-4"></i>
                {{ ucfirst(str_replace('_', ' ', $exam->question_type)) }}
            </span>

            <span class="ai-meta-pill">
                <i data-lucide="activity" class="w-4 h-4"></i>
                {{ ucfirst($exam->difficulty) }}
            </span>

            <span class="ai-meta-pill">
                <i data-lucide="hash" class="w-4 h-4"></i>
                {{ $exam->question_count }} questions
            </span>

            <div class="tu-ai-stat-actions">
                <a href="{{ route('ai.exams.index', $ctxQ) }}" class="ai-action-btn ai-action-btn-soft">
                    <i data-lucide="clock-3" class="w-4 h-4"></i>
                    History
                </a>

                <a href="{{ route('ai.exams.create', $ctxQ) }}" class="ai-action-btn ai-action-btn-primary">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Generate Another
                </a>
            </div>
        </div>

        <div class="tu-card tu-ai-details-card tu-in tu-d-6 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="clipboard-list" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Questions</h2>
                        <p>{{ $exam->question_count }} generated question(s)</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4">
                <div class="ai-question-list">
                    @foreach ($payload['questions'] ?? [] as $index => $question)
                        <div class="tu-card tu-ai-question-card">
                            <div class="ai-question-head">
                                <span class="ai-question-number">{{ $index + 1 }}</span>
                                <h3 class="ai-question-title">Question {{ $index + 1 }}</h3>
                            </div>

                            <div class="ai-question-text">
                                {{ $question['question'] ?? '' }}
                            </div>

                            @if ($exam->question_type === 'mcq' || $exam->question_type === 'true_false')
                                <div class="ai-options-list">
                                    @foreach ($question['options'] ?? [] as $option)
                                        <div class="ai-option-item">
                                            {{ $option }}
                                        </div>
                                    @endforeach
                                </div>

                                <div>
                                    <div class="ai-answer-label">Correct Answer</div>
                                    <div class="ai-answer-box">
                                        {{ $question['correct_answer'] ?? '' }}
                                    </div>
                                </div>
                            @endif

                            @if ($exam->question_type === 'short_answer')
                                <div>
                                    <div class="ai-answer-label">Expected Answer</div>
                                    <div class="ai-answer-box">
                                        {{ $question['expected_answer'] ?? '' }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>
</div>
@endsection