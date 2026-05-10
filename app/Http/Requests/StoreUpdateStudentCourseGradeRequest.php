<?php

namespace App\Http\Requests;

use App\Models\StudentCourseGrade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreUpdateStudentCourseGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $letters = StudentCourseGrade::finalLetterGrades();

        return [
            'exam_1_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'exam_2_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'midterm_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'final_letter_grade' => ['nullable', 'string', 'in:'.implode(',', $letters)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $data = $validator->getData();

            $hasExam1 = $this->numericFieldFilled($data['exam_1_score'] ?? null);
            $hasExam2 = $this->numericFieldFilled($data['exam_2_score'] ?? null);
            $hasMidterm = $this->numericFieldFilled($data['midterm_score'] ?? null);
            $hasFinal = isset($data['final_letter_grade'])
                && $data['final_letter_grade'] !== null
                && $data['final_letter_grade'] !== '';

            $hasExamTrack = $hasExam1 || $hasExam2;

            if ($hasExamTrack && $hasMidterm) {
                $validator->errors()->add(
                    'grade',
                    'Use either the exam track (Exam 1 and/or Exam 2) or the midterm field — not both.'
                );
            }

            if (! $hasExamTrack && ! $hasMidterm && ! $hasFinal) {
                $validator->errors()->add('grade', 'Enter at least one grade field.');
            }
        });
    }

    /**
     * True when the client sent a numeric score (including 0).
     */
    private function numericFieldFilled(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return is_numeric($value);
    }
}
