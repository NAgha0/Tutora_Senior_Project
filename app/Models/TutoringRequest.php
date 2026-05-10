<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TutoringRequest extends Model
{
    public const SESSION_ONLINE = 'online';

    public const SESSION_IN_PERSON = 'in_person';

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Tutoring request rows that keep workspace + materials access (session may still be scheduled).
     *
     * @return list<string>
     */
    public static function workspaceThreadStatuses(): array
    {
        return [self::STATUS_ACCEPTED, self::STATUS_SCHEDULED];
    }

    /**
     * Status values where a student may still have an open booking with a tutor (pending or accepted).
     *
     * @return list<string>
     */
    public static function pendingOrAcceptedStatuses(): array
    {
        return [self::STATUS_PENDING, self::STATUS_ACCEPTED];
    }

    /**
     * Tutoring request rows that may open the student–tutor course chat thread.
     *
     * @return list<string>
     */
    public static function chatThreadStatuses(): array
    {
        return array_merge(self::workspaceThreadStatuses(), [self::STATUS_CANCELLED]);
    }

    protected $fillable = [
        'student_user_id',
        'tutor_user_id',
        'course_id',
        'preferred_time',
        'session_mode',
        'message',
        'status',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function tutoringSession(): HasOne
    {
        return $this->hasOne(TutoringSession::class);
    }
}

