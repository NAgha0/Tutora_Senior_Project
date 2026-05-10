<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseTutor extends Model
{
    public const TEACHING_ONLINE_ONLY = 'online_only';

    public const TEACHING_IN_PERSON_ONLY = 'in_person_only';

    public const TEACHING_HYBRID = 'hybrid';

    protected $table = 'course_tutors';

    protected $fillable = [
        'course_id',
        'tutor_user_id',
        'approved_by_user_id',
        'approved_at',
        'teaching_mode',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Whether a tutoring request session_mode is allowed for this tutor–course teaching_mode.
     */
    public function allowsSessionMode(string $sessionMode): bool
    {
        return self::sessionModeAllowedForTeachingMode((string) $this->teaching_mode, $sessionMode);
    }

    public static function sessionModeAllowedForTeachingMode(string $teachingMode, string $sessionMode): bool
    {
        return match ($teachingMode) {
            self::TEACHING_ONLINE_ONLY => $sessionMode === TutoringRequest::SESSION_ONLINE,
            self::TEACHING_IN_PERSON_ONLY => $sessionMode === TutoringRequest::SESSION_IN_PERSON,
            self::TEACHING_HYBRID => in_array($sessionMode, [
                TutoringRequest::SESSION_ONLINE,
                TutoringRequest::SESSION_IN_PERSON,
            ], true),
            default => false,
        };
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_user_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
