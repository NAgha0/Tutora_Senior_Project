@php
    use App\Models\StudentCourseGrade;
    use App\Support\ProgressionDisplay;
@endphp

<div class="tu-card p-4 mb-4">
    <div class="tu-card-header">
        <div class="tu-card-header-left">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="bar-chart-3" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-card-copy">
                <h2>Student grades</h2>
                <p>Details shared by the student for this course.</p>
            </div>
        </div>
    </div>

    @if(!$studentCourseGrade)
        <div class="tu-empty-state !text-left !p-0">
            <p>The student has not entered grades for this course yet.</p>
        </div>
    @else
        @php
            $g = $studentCourseGrade;
            $hasExam1 = $g->exam_1_score !== null;
            $hasExam2 = $g->exam_2_score !== null;
            $hasMidterm = $g->midterm_score !== null;
            $hasFinalLetter = filled($g->final_letter_grade);

            $examMode = $hasExam1 || $hasExam2;
            $midtermMode = $hasMidterm && !$examMode;
            $finalOnlyMode = !$examMode && !$hasMidterm && $hasFinalLetter;
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @if($examMode)
                @if($hasExam1)
                    <div class="tu-overview-card">
                        <div class="tu-overview-label">Exam 1</div>
                        <div class="tu-overview-value">{{ $g->exam_1_score }}</div>
                    </div>
                @endif
                @if($hasExam2)
                    <div class="tu-overview-card">
                        <div class="tu-overview-label">Exam 2</div>
                        <div class="tu-overview-value">{{ $g->exam_2_score }}</div>
                    </div>
                @endif
                @if($hasFinalLetter)
                    <div class="tu-overview-card">
                        <div class="tu-overview-label">Final letter</div>
                        <div class="tu-overview-value">{{ $g->final_letter_grade }}</div>
                    </div>
                @endif
            @elseif($midtermMode)
                <div class="tu-overview-card">
                    <div class="tu-overview-label">Midterm</div>
                    <div class="tu-overview-value">{{ $g->midterm_score }}</div>
                </div>
                @if($hasFinalLetter)
                    <div class="tu-overview-card">
                        <div class="tu-overview-label">Final letter</div>
                        <div class="tu-overview-value">{{ $g->final_letter_grade }}</div>
                    </div>
                @endif
            @elseif($finalOnlyMode)
                <div class="tu-overview-card">
                    <div class="tu-overview-label">Final letter</div>
                    <div class="tu-overview-value">{{ $g->final_letter_grade }}</div>
                </div>
            @else
                @if($hasFinalLetter)
                    <div class="tu-overview-card">
                        <div class="tu-overview-label">Final letter</div>
                        <div class="tu-overview-value">{{ $g->final_letter_grade }}</div>
                    </div>
                @endif
            @endif
        </div>

        @php $progressionPctDisplay = ProgressionDisplay::formatFromGrade($g); @endphp
        @if($g->final_quality_points !== null || $g->progression_percentage !== null)
            <div class="mt-4 pt-4 border-t border-[var(--line)]">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                    @if($g->final_quality_points !== null)
                        <div class="tu-overview-card">
                            <div class="tu-overview-label">GPA-equivalent value</div>
                            <div class="text-[11px] text-[var(--ink-3)] mb-1">Based on the final letter grade</div>
                            <div class="tu-overview-value">{{ $g->final_quality_points }}</div>
                        </div>
                    @endif

                    @if($g->progression_percentage !== null)
                        <div class="tu-overview-card">
                            <div class="tu-overview-label">Progression (%)</div>
                            <div class="tu-overview-value">
                                {{ $progressionPctDisplay ?? '—' }}
                            </div>

                            @if($progressionPctDisplay)
                                <div class="text-[11px] text-[var(--ink-2)] mt-1">
                                    @if($g->progression_source === StudentCourseGrade::PROGRESSION_EXAM_PAIR)
                                        based on exams
                                    @elseif($g->progression_source === StudentCourseGrade::PROGRESSION_EXAM2_FINAL)
                                        based on exam 2 → final
                                    @elseif($g->progression_source === StudentCourseGrade::PROGRESSION_MIDTERM_FINAL)
                                        based on midterm → final
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="text-[12px] text-[var(--ink-3)] mt-3">
            Last updated {{ $g->updated_at->diffForHumans() }}
        </div>
    @endif
</div>