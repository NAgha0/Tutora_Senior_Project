<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class TutoringSession extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'tutoring_request_id',
        'student_user_id',
        'tutor_user_id',
        'course_id',
        'session_mode',
        'status',
        'starts_at',
        'ends_at',
        'completed_at',
        'meeting_link',
        'location',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'completed_at' => 'datetime',
            'no_show_reported_at' => 'datetime',
            'no_show_warning_seen_at' => 'datetime',
            'no_show_xp_penalty_applied' => 'boolean',
        ];
    }

    public function tutoringRequest(): BelongsTo
    {
        return $this->belongsTo(TutoringRequest::class);
    }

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

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'tutoring_session_id');
    }

    public function hasPendingCancellation(): bool
    {
        if ($this->relationLoaded('messages')) {
            return $this->messages
                ->where('message_type', Message::TYPE_SESSION_CANCELLATION)
                ->where('cancellation_status', Message::CANCELLATION_PENDING)
                ->isNotEmpty();
        }

        return $this->messages()
            ->where('message_type', Message::TYPE_SESSION_CANCELLATION)
            ->where('cancellation_status', Message::CANCELLATION_PENDING)
            ->exists();
    }

    /**
     * Effective status: cancelled stays cancelled; otherwise past end time counts as completed.
     */
    public function effectiveStatus(?Carbon $now = null): string
    {
        $now = $now ?? Carbon::now();

        if ($this->status === self::STATUS_CANCELLED) {
            return self::STATUS_CANCELLED;
        }

        if ($this->ends_at && $this->ends_at->lte($now)) {
            return self::STATUS_COMPLETED;
        }

        return $this->status;
    }
}
