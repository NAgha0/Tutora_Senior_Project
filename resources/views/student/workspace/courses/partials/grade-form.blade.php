@php
    $g = $studentCourseGrade;
@endphp

<div class="tu-card tu-content-card tu-in tu-d-2 p-5 mb-4">
    <div class="tu-card-header">
        <div class="tu-card-header-left">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="bar-chart-3" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-card-copy">
                <h2>Grade Tracking</h2>
                <p>Optional — share your scores so your tutors can follow your progress.</p>
            </div>
        </div>
    </div>

    @if($errors->has('grade'))
        <div class="mb-4 rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 tu-alert-blue-soft">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            {{ $errors->first('grade') }}
        </div>
    @endif

    <form method="post" action="{{ route('student.workspace.courses.grades.update', $course) }}" id="student-course-grade-form" data-grade-form>
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="grade-exam-1" class="tu-grade-label">Exam 1</label>
                <input type="number" name="exam_1_score" id="grade-exam-1" class="tu-grade-input" step="0.01" min="0" max="100"
                       value="{{ old('exam_1_score', $g?->exam_1_score) }}"
                       autocomplete="off"
                       aria-describedby="grade-track-status"
                       placeholder="0–100">
                @error('exam_1_score')
                    <div class="tu-grade-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="grade-exam-2" class="tu-grade-label">Exam 2</label>
                <input type="number" name="exam_2_score" id="grade-exam-2" class="tu-grade-input" step="0.01" min="0" max="100"
                       value="{{ old('exam_2_score', $g?->exam_2_score) }}"
                       autocomplete="off"
                       aria-describedby="grade-track-status"
                       placeholder="0–100">
                @error('exam_2_score')
                    <div class="tu-grade-error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="grade-midterm" class="tu-grade-label">Midterm</label>
                <input type="number" name="midterm_score" id="grade-midterm" class="tu-grade-input" step="0.01" min="0" max="100"
                       value="{{ old('midterm_score', $g?->midterm_score) }}"
                       autocomplete="off"
                       aria-describedby="grade-track-status"
                       placeholder="0–100">
                @error('midterm_score')
                    <div class="tu-grade-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3">
            <p id="grade-track-status" class="text-xs font-semibold text-slate-500 mb-2" role="status" aria-live="polite"></p>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button"
                        class="tu-grade-link d-none"
                        id="grade-switch-track">
                    Switch track
                </button>

                <button type="button"
                        class="tu-grade-link-muted d-none"
                        id="grade-clear-conflict">
                    Clear conflicting fields
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label for="grade-final-letter" class="tu-grade-label">Final letter grade</label>
                <select name="final_letter_grade" id="grade-final-letter" class="tu-grade-input">
                    <option value="">—</option>
                    @foreach($finalLetterOptions as $letter)
                        <option value="{{ $letter }}" @selected(old('final_letter_grade', $g?->final_letter_grade) === $letter)>
                            {{ $letter }}
                        </option>
                    @endforeach
                </select>
                @error('final_letter_grade')
                    <div class="tu-grade-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @php
            $progressionPctDisplay = $g ? \App\Support\ProgressionDisplay::formatFromGrade($g) : null;
        @endphp

        @if($g && (filled($g->final_letter_grade) || $g->final_quality_points !== null || $g->progression_percentage !== null))
            <div class="mt-5 rounded-3xl border border-blue-100 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-9 h-9 rounded-2xl tu-bg-blue-50 flex items-center justify-center">
                        <i data-lucide="clipboard-check" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-[var(--ink)]">Derived Summary</h3>
                        <p class="text-xs text-slate-400">Calculated from your submitted grade values.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @if(filled($g->final_letter_grade))
                        <div class="tu-grade-summary-card">
                            <p class="tu-grade-summary-label">Final letter grade</p>
                            <p class="tu-grade-summary-value">{{ $g->final_letter_grade }}</p>
                        </div>
                    @endif

                    @if($g->final_quality_points !== null)
                        <div class="tu-grade-summary-card">
                            <p class="tu-grade-summary-label">GPA-equivalent value</p>
                            <p class="text-[11px] text-slate-400 mt-1">Based on your final letter grade</p>
                            <p class="tu-grade-summary-value mt-2">{{ $g->final_quality_points }}</p>
                        </div>
                    @endif

                    @if($g->progression_percentage !== null)
                        <div class="tu-grade-summary-card">
                            <p class="tu-grade-summary-label">Progression</p>
                            <p class="tu-grade-summary-value">
                                {{ $progressionPctDisplay ?? '—' }}
                            </p>

                            @if($progressionPctDisplay)
                                <p class="text-[11px] text-slate-400 mt-1">
                                    @if($g->progression_source === \App\Models\StudentCourseGrade::PROGRESSION_EXAM_PAIR)
                                        Based on exams
                                    @elseif($g->progression_source === \App\Models\StudentCourseGrade::PROGRESSION_EXAM2_FINAL)
                                        Based on exam 2 → final
                                    @elseif($g->progression_source === \App\Models\StudentCourseGrade::PROGRESSION_MIDTERM_FINAL)
                                        Based on midterm → final
                                    @endif
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="mt-5">
            <button type="submit" class="tu-pill">
                <i data-lucide="save" class="w-3.5 h-3.5"></i>
                Save grades
            </button>
        </div>
    </form>
</div>

<style>
    .tu-grade-label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }

    .tu-grade-input {
        width: 100%;
        min-height: 44px;
        border-radius: 16px !important;
        border: 1px solid #dbeafe !important;
        background: #fff;
        padding: 10px 13px;
        font-size: 13px !important;
        font-weight: 700;
        color: var(--ink, #0f172a);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    .tu-grade-input:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
    }

    .tu-grade-input.opacity-50 {
        background: #f3f4f6;
        color: #94a3b8;
    }

    .tu-grade-error {
        margin-top: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #1d4ed8;
    }

    .tu-grade-link {
        font-size: 12px;
        font-weight: 800;
        color: #2563eb;
        background: transparent;
        border: none;
        padding: 0;
    }

    .tu-grade-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .tu-grade-link-muted {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        padding: 0;
    }

    .tu-grade-link-muted:hover {
        color: #2563eb;
        text-decoration: underline;
    }

    .tu-grade-summary-card {
        border: 1px solid #f3f4f6;
        background: #f3f4f6;
        border-radius: 18px;
        padding: 14px;
    }

    .tu-grade-summary-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #64748b;
    }

    .tu-grade-summary-value {
        margin-top: 8px;
        font-size: 22px;
        line-height: 1;
        font-weight: 900;
        color: #0f172a;
    }
</style>

<script>
(function () {
    var form = document.getElementById('student-course-grade-form');
    if (!form) return;

    var exam1 = form.querySelector('#grade-exam-1');
    var exam2 = form.querySelector('#grade-exam-2');
    var midterm = form.querySelector('#grade-midterm');
    var statusEl = form.querySelector('#grade-track-status');
    var btnSwitch = form.querySelector('#grade-switch-track');
    var btnClear = form.querySelector('#grade-clear-conflict');

    function hasNum(el) {
        var v = el.value;
        return v !== '' && v !== null && String(v).trim() !== '';
    }

    function trackFromValues() {
        var e1 = hasNum(exam1);
        var e2 = hasNum(exam2);
        var m = hasNum(midterm);
        if (m && (e1 || e2)) return 'conflict';
        if (m) return 'midterm';
        if (e1 || e2) return 'exam';
        return 'none';
    }

    function setMuted(el, muted) {
        el.disabled = muted;
        el.classList.toggle('opacity-50', muted);
        el.setAttribute('aria-disabled', muted ? 'true' : 'false');
        var col = el.closest('.col-md-4');
        if (col) col.classList.toggle('opacity-75', muted);
    }

    function applyTrack() {
        var t = trackFromValues();
        if (t === 'conflict') {
            setMuted(exam1, false);
            setMuted(exam2, false);
            setMuted(midterm, false);
            statusEl.textContent = 'Choose exam scores or midterm — not both. Clear one track below.';
            statusEl.className = 'text-xs font-semibold text-blue-700 mb-2';
            btnSwitch.classList.add('d-none');
            btnClear.classList.remove('d-none');
            return;
        }
        btnClear.classList.add('d-none');
        if (t === 'midterm') {
            exam1.value = '';
            exam2.value = '';
            setMuted(exam1, true);
            setMuted(exam2, true);
            setMuted(midterm, false);
            statusEl.textContent = 'Midterm track selected — exam fields are not used for this submission.';
            statusEl.className = 'text-xs font-semibold text-slate-500 mb-2';
            btnSwitch.classList.remove('d-none');
            btnSwitch.textContent = 'Switch to exam track';
            return;
        }
        if (t === 'exam') {
            midterm.value = '';
            setMuted(exam1, false);
            setMuted(exam2, false);
            setMuted(midterm, true);
            statusEl.textContent = 'Exam track selected — midterm is not used for this submission.';
            statusEl.className = 'text-xs font-semibold text-slate-500 mb-2';
            btnSwitch.classList.remove('d-none');
            btnSwitch.textContent = 'Switch to midterm track';
            return;
        }
        setMuted(exam1, false);
        setMuted(exam2, false);
        setMuted(midterm, false);
        statusEl.textContent = 'Enter exams, midterm, or final letter. Exams and midterm cannot be combined.';
        statusEl.className = 'text-xs font-semibold text-slate-500 mb-2';
        btnSwitch.classList.add('d-none');
    }

    function clearExamFields() {
        exam1.value = '';
        exam2.value = '';
    }

    function clearMidtermField() {
        midterm.value = '';
    }

    function onExamInput() {
        if (hasNum(exam1) || hasNum(exam2)) {
            clearMidtermField();
        }
        applyTrack();
    }

    function onMidtermInput() {
        if (hasNum(midterm)) {
            clearExamFields();
        }
        applyTrack();
    }

    exam1.addEventListener('input', onExamInput);
    exam2.addEventListener('input', onExamInput);
    midterm.addEventListener('input', onMidtermInput);

    btnSwitch.addEventListener('click', function () {
        var t = trackFromValues();
        if (t === 'midterm') {
            clearMidtermField();
            applyTrack();
            exam1.focus();
            return;
        }
        if (t === 'exam') {
            clearExamFields();
            applyTrack();
            midterm.focus();
        }
    });

    btnClear.addEventListener('click', function () {
        clearMidtermField();
        clearExamFields();
        applyTrack();
    });

    form.addEventListener('submit', function () {
        var t = trackFromValues();
        exam1.disabled = false;
        exam2.disabled = false;
        midterm.disabled = false;
        if (t === 'midterm') {
            clearExamFields();
        } else if (t === 'exam') {
            clearMidtermField();
        }
    });

    applyTrack();
})();
</script>
