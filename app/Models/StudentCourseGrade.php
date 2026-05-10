<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentCourseGrade extends Model
{
    public const PROGRESSION_EXAM_PAIR = 'exam_pair';

    public const PROGRESSION_EXAM2_FINAL = 'exam2_final';

    public const PROGRESSION_MIDTERM_FINAL = 'midterm_final';

    /**
     * @var list<string>
     */
    public static function finalLetterGrades(): array
    {
        return [
            'A+', 'A', 'A-',
            'B+', 'B', 'B-',
            'C+', 'C', 'C-',
            'D+', 'D',
            'F', 'UW',
        ];
    }

    protected $fillable = [
        'student_user_id',
        'course_id',
        'exam_1_score',
        'exam_2_score',
        'midterm_score',
        'final_letter_grade',
        'final_numeric_score',
        'final_quality_points',
        'progression_percentage',
        'progression_source',
    ];

    protected function casts(): array
    {
        return [
            'exam_1_score' => 'decimal:2',
            'exam_2_score' => 'decimal:2',
            'midterm_score' => 'decimal:2',
            'final_numeric_score' => 'decimal:2',
            'final_quality_points' => 'decimal:1',
            'progression_percentage' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
