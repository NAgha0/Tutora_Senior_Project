<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    public const TYPE_SESSION_CANCELLATION = 'session_cancellation';

    public const CANCELLATION_PENDING = 'pending';

    public const CANCELLATION_CONFIRMED = 'confirmed';

    public const CANCELLATION_DISMISSED = 'dismissed';

    protected $fillable = [
        'conversation_id',
        'course_id',
        'tutor_user_id',
        'student_user_id',
        'sender_user_id',
        'body',
        'read_at',
        'message_type',
        'tutoring_session_id',
        'cancellation_status',
        'cancellation_requested_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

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

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function tutoringSession(): BelongsTo
    {
        return $this->belongsTo(TutoringSession::class);
    }

    public function cancellationRequestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancellation_requested_by_user_id');
    }
}
