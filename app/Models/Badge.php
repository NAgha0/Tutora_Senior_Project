<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_label',
        'description',
        'unlock_hint',
        'icon',
        'accent_color',
        'category',
        'sort_order',
        'is_active',
        'criteria_key',
        'criteria_value',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'criteria_value' => 'array',
        ];
    }

    public function tutorBadges(): HasMany
    {
        return $this->hasMany(TutorBadge::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
