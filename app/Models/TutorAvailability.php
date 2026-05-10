<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorAvailability extends Model
{
    protected $fillable = [
        'tutor_user_id',
        'type',
        'available_date',
        'day_of_week',
        'start_time',
        'end_time',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_user_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'weekly' ? 'Weekly' : 'Specific Date';
    }

    public function getDayNameAttribute(): ?string
    {
        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        return $this->day_of_week !== null ? ($days[$this->day_of_week] ?? null) : null;
    }
}