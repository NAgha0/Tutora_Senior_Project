<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseAssignment extends Model
{
    protected $fillable = [
        'course_id',
        'student_user_id',
        'tutor_user_id',
        'title',
        'instructions',
        'due_date',
        'marks',
        'attachment_path',
        'attachment_name',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'marks' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_user_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(CourseAssignmentSubmission::class, 'course_assignment_id');
    }
}