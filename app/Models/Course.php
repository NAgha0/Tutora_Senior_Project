<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['department_id', 'code', 'title', 'credits', 'description'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function tutorRequest()
    {
        return $this->hasOne(TutorRequest::class);
    }

    public function tutors()
    {
        return $this->belongsToMany(User::class, 'course_tutors', 'course_id', 'tutor_user_id')
            ->withPivot(['approved_by_user_id', 'approved_at', 'teaching_mode'])
            ->withTimestamps();
    }

    public function courseTutors(): HasMany
    {
        return $this->hasMany(CourseTutor::class);
    }

    public function transcripts()
    {
        return $this->hasMany(Transcript::class);
    }

    public function tutorEvaluations()
    {
        return $this->hasMany(TutorEvaluation::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function tutoringRequests()
    {
        return $this->hasMany(TutoringRequest::class);
    }

    public function studentCourseGrades()
    {
        return $this->hasMany(StudentCourseGrade::class);
    }
}
