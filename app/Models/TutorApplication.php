<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorApplication extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'tutor_request_id',
        'student_user_id',
        'message',
        'status',
        'decided_by_user_id',
        'decided_at',
    ];

    public function tutorRequest()
    {
        return $this->belongsTo(TutorRequest::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by_user_id');
    }
}
