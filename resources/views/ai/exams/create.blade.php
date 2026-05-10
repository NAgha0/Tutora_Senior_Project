@extends('layouts.app')

@section('title', 'Tutora AI — Generate Exam')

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

<div class="tu-page-shell ai-exam-create">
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
                    <h1 class="tu-title">Tutora AI</h1>
                    <p class="tu-subtitle">Generate a practice exam by topic, difficulty, and question type.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $dashboardRoute }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if ($errors->has('ai'))
            <div class="ai-alert ai-alert-danger">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span>{{ $errors->first('ai') }}</span>
            </div>
        @endif

        @if ($errors->any() && !$errors->has('ai'))
            <div class="ai-alert ai-alert-danger">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-ai-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="sparkles" class="w-4 h-4 tu-text-blue"></i>
            </span>

            <div class="tu-stat-copy">
                <p>AI Exam Generator</p>
                <p>Practice Exam</p>
            </div>

            <div class="tu-ai-stat-action">
                <a href="{{ route('ai.exams.index', $ctxQ) }}" class="ai-action-btn ai-action-btn-soft">
                    <i data-lucide="clock-3" class="w-4 h-4"></i>
                    View History
                </a>
            </div>
        </div>

        <div class="tu-card tu-ai-form-card tu-in tu-d-6 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="clipboard-list" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Generate Practice Exam</h2>
                        <p>Choose the exam settings and let Tutora AI create a practice set.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4">
                <form method="POST" action="{{ route('ai.exams.store') }}">
                    @csrf
                    <input type="hidden" name="ctx" value="{{ $aiCtx }}">

                    <div class="ai-form-grid">
                        <div class="ai-form-group">
                            <label class="ai-form-label" for="topic">Topic</label>
                            <input id="topic" type="text" name="topic"
                                class="ai-form-control @error('topic') is-invalid @enderror" value="{{ old('topic') }}" required>
                        </div>

                        <div class="ai-form-group">
                            <label class="ai-form-label" for="question_type">Question Type</label>
                            <select id="question_type" name="question_type"
                                class="ai-form-select @error('question_type') is-invalid @enderror" required>
                                <option value="mcq" @selected(old('question_type', config('ai.exam.default_question_type')) === 'mcq')>Multiple Choice</option>
                                <option value="true_false" @selected(old('question_type') === 'true_false')>True / False</option>
                            </select>
                        </div>

                        <div class="ai-form-group">
                            <label class="ai-form-label" for="difficulty">Difficulty</label>
                            <select id="difficulty" name="difficulty"
                                class="ai-form-select @error('difficulty') is-invalid @enderror" required>
                                <option value="easy" @selected(old('difficulty') === 'easy')>Easy</option>
                                <option value="medium" @selected(old('difficulty', config('ai.exam.default_difficulty')) === 'medium')>Medium</option>
                                <option value="hard" @selected(old('difficulty') === 'hard')>Hard</option>
                            </select>
                        </div>

                        <div class="ai-form-group">
                            <label class="ai-form-label" for="question_count">Number of Questions</label>
                            <input id="question_count" type="number" name="question_count"
                                class="ai-form-control @error('question_count') is-invalid @enderror" min="1"
                                max="{{ config('ai.exam.max_question_count', 5) }}"
                                value="{{ old('question_count', config('ai.exam.default_question_count')) }}" required>
                        </div>
                    </div>

                    <div class="ai-form-actions">
                        <button type="submit" class="ai-action-btn ai-action-btn-primary">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            Generate Exam
                        </button>
                    </div>
                </form>

                @if(session('generatedExam'))
                    @php
                        $generatedExam = session('generatedExam');
                        $payload = $generatedExam->output_payload ?? [];
                        $questions = $payload['questions'] ?? [];
                    @endphp
                

                    <div class="tu-card tu-in mt-4 p-4">
                        <div class="tu-card-header mb-3">
                            <div class="tu-card-header-left">
                                <span class="tu-section-icon tu-bg-blue-50">
                                    <i data-lucide="file-text" class="w-4 h-4 tu-text-blue"></i>
                                </span>
                                <div class="tu-card-copy">
                                    <h2>Generated Exam</h2>
                                    <p>{{ $generatedExam->topic }} · {{ ucfirst($generatedExam->difficulty) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm text-slate-700">
                            @forelse($questions as $index => $question)
                                <div class="p-3 rounded-xl border border-slate-200 bg-white">
                                    <p class="font-semibold">
                                        {{ $index + 1 }}. {{ $question['question'] ?? 'Question unavailable' }}
                                    </p>

                                    @if(!empty($question['choices']))
                                        <ul class="mt-2 space-y-1">
                                            @foreach($question['choices'] as $choice)
                                                <li>• {{ $choice }}</li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if(!empty($question['answer']))
                                        <p class="mt-2 text-xs text-blue-700 font-semibold">
                                            Answer: {{ $question['answer'] }}
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">The exam was generated, but no questions were found in the payload.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection