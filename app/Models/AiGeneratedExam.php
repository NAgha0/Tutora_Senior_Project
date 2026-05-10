<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGeneratedExam extends Model
{
    protected $fillable = [
        'user_id',
        'topic',
        'question_type',
        'difficulty',
        'question_count',
        'input_payload',
        'output_payload',
    ];

    protected $casts = [
        'input_payload' => 'array',
        'output_payload' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}