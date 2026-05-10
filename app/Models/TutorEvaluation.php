<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorEvaluation extends Model
{
    /** @var list<string> Ordered rating columns stored on each evaluation row. */
    public const RATING_FIELDS = [
        'knowledge_rating',
        'clarity_rating',
        'helpfulness_rating',
        'communication_rating',
        'punctuality_rating',
        'method_rating',
        'professionalism_rating',
        'preparedness_rating',
        'satisfaction_rating',
    ];

    protected $fillable = [
        'student_user_id',
        'tutor_user_id',
        'course_id',
        'knowledge_rating',
        'clarity_rating',
        'helpfulness_rating',
        'communication_rating',
        'punctuality_rating',
        'method_rating',
        'professionalism_rating',
        'preparedness_rating',
        'satisfaction_rating',
        'comment',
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

    public function averageRating(): float
    {
        return round(collect(array_map(
            fn (string $f) => $this->{$f},
            self::RATING_FIELDS
        ))->avg(), 2);
    }
}