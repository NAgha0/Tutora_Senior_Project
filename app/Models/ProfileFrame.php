<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfileFrame extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'avatar_wrapper_class',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function tutorOwnerships(): HasMany
    {
        return $this->hasMany(TutorProfileFrame::class);
    }
}
