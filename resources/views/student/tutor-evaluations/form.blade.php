@extends('layouts.app')

@section('title', 'Tutor Evaluation Form — Tutora')

@section('content')
<style>
    html, body { background: #f3f4f6 !important; }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: #f3f4f6;
        z-index: -9999;
    }

    .student-evaluation-create.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-evaluation-create .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, 0.72);
        --ink-3: rgba(15, 23, 42, 0.52);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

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

    .tu-form-card,
    .tu-form-card:hover {
        border: none;
    }

    .tu-tutor-summary {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border: 1px solid #dbeafe;
        border-radius: 22px;
        background: #f3f4f6;
        margin-bottom: 18px;
    }

    .tu-tutor-avatar {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .tu-tutor-name {
        font-size: 17px;
        font-weight: 850;
        color: var(--ink);
        line-height: 1.25;
    }

    .tu-tutor-course {
        margin-top: 4px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .tu-eval-form-grid {
        display: grid;
        gap: 14px;
    }

    .tu-question-card {
        border: 1px solid #dbeafe;
        background: #fff;
        border-radius: 22px;
        padding: 18px;
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .tu-question-card:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 28px -24px rgba(37, 99, 235, .45);
    }

    .tu-question-top {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
    }

    .tu-question-number {
        width: 34px;
        height: 34px;
        border-radius: 14px;
        background: #ffffff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tu-question-label {
        font-size: 14px;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.45;
        padding-top: 5px;
    }

    .tu-rating-row {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 8px;
    }

    @media (max-width: 760px) {
        .tu-rating-row {
            grid-template-columns: 1fr;
        }
    }

    .tu-rating-option {
        cursor: pointer;
        position: relative;
    }

    .tu-rating-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .tu-rating-box {
        min-height: 58px;
        border-radius: 16px;
        border: 1px solid #f3f4f6;
        background: #f3f4f6;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .tu-rating-num {
        font-size: 14px;
        font-weight: 900;
        color: #2563eb;
    }

    .tu-rating-label {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
    }

    .tu-rating-option:hover .tu-rating-box {
        transform: translateY(-1px);
        border-color: #bfdbfe;
        background: #ffffff;
    }

    .tu-rating-option input:checked + .tu-rating-box {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: 0 12px 24px -18px rgba(37, 99, 235, .65);
    }

    .tu-rating-option input:checked + .tu-rating-box .tu-rating-num,
    .tu-rating-option input:checked + .tu-rating-box .tu-rating-label {
        color: #fff;
    }

    .tu-comment-card {
        border: 1px solid #dbeafe;
        border-radius: 22px;
        padding: 18px;
        background: #fff;
    }

    .tu-section-label {
        font-size: 14px;
        font-weight: 850;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .tu-form-control {
        width: 100%;
        border-radius: 16px !important;
        border: 1px solid #dbeafe !important;
        background: #fff;
        padding: 12px 14px;
        font-size: 13px !important;
        color: var(--ink);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .tu-form-control:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
    }

    .tu-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .tu-submit-btn {
        min-height: 44px;
        padding: 0 20px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 850;
        border: 1px solid #1d4ed8;
        background: #2563eb;
        color: #fff;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease;
    }

    .tu-submit-btn:hover {
        transform: translateY(-1px);
        background: #1d4ed8;
        box-shadow: 0 14px 28px -20px rgba(37, 99, 235, .65);
    }

    .tu-back-btn {
        min-height: 44px;
        padding: 0 20px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 850;
        text-decoration: none;
        border: 1px solid #bfdbfe;
        background: #ffffff;
        color: #2563eb;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease;
    }

    .tu-back-btn:hover {
        transform: translateY(-1px);
        background: #dbeafe;
        color: #1d4ed8;
        box-shadow: 0 12px 24px -18px rgba(37, 99, 235, .45);
    }

    .tu-invalid {
        margin-top: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #1d4ed8;
    }

    .tu-chip-blue {
        min-height: 30px;
        padding: 0 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 800;
        border: 1px solid #bfdbfe;
        background: #f3f4f6;
        color: #1d4ed8;
    }
</style>

<div class="tu-page-shell student-evaluation-create">
    @include('student.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Anonymous Tutor Evaluation</h1>
                    <p class="tu-subtitle">Rate your tutoring experience honestly. Your feedback can only be submitted once.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.tutor-evaluations.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-card tu-form-card tu-in tu-d-2 p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="star" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Evaluation Form</h2>
                        <p>Choose one rating from 1 to 5 for each question.</p>
                    </div>
                </div>

                <span class="tu-chip-blue">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    One submission only
                </span>
            </div>

            <div class="tu-tutor-summary">
                <div class="tu-tutor-avatar user-avatar-round">
                    @include('profile.partials.avatar-face', ['user' => $tutor])
                </div>

                <div class="min-w-0">
                    <p class="tu-tutor-name">{{ $tutor->display_name }}</p>
                    <p class="tu-tutor-course">{{ $course->code }} — {{ $course->title }}</p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('student.tutor-evaluations.store', ['course' => $course->id, 'tutor' => $tutor->id]) }}">
                @csrf

                @php
                    $labels = ['Very Bad', 'Bad', 'Average', 'Good', 'Excellent'];
                @endphp

                <div class="tu-eval-form-grid">
                    @foreach ([['knowledge_rating', 'How do you rate the tutor’s knowledge of the course?'], ['clarity_rating', 'How clear was the tutor’s explanation?'], ['helpfulness_rating', 'How helpful was the tutor during the learning process?'], ['communication_rating', 'How do you rate the tutor’s communication and attitude?'], ['punctuality_rating', 'How punctual and reliable was the tutor?'], ['method_rating', 'How effective was the tutor’s teaching method?'], ['professionalism_rating', 'How professional was the tutor?'], ['preparedness_rating', 'How prepared was the tutor before the session?'], ['satisfaction_rating', 'How satisfied were you with the tutor\'s performance?']] as $index => [$name, $question])
                        <div class="tu-question-card">
                            <div class="tu-question-top">
                                <span class="tu-question-number">{{ $index + 1 }}</span>
                                <p class="tu-question-label">{{ $question }}</p>
                            </div>

                            <div class="tu-rating-row">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="tu-rating-option">
                                        <input type="radio" name="{{ $name }}" value="{{ $i }}"
                                               {{ old($name) == $i ? 'checked' : '' }} required>
                                        <span class="tu-rating-box">
                                            <span class="tu-rating-num">{{ $i }}</span>
                                            <span class="tu-rating-label">{{ $labels[$i - 1] }}</span>
                                        </span>
                                    </label>
                                @endfor
                            </div>

                            @error($name)
                                <div class="tu-invalid">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <div class="tu-comment-card mt-4">
                    <div class="tu-section-label">Additional Comments</div>
                    <textarea name="comment" rows="5" class="tu-form-control @error('comment') is-invalid @enderror"
                              placeholder="Write any extra feedback here...">{{ old('comment') }}</textarea>
                </div>

                <div class="tu-form-actions">
                    <button type="submit" class="tu-submit-btn">
                        <i data-lucide="star" class="w-4 h-4"></i>
                        Submit Evaluation
                    </button>

                    <a href="{{ route('student.tutor-evaluations.index') }}" class="tu-back-btn">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Back
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
