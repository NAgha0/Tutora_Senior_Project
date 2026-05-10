<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CollectibleCard extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon_class',
        'rarity',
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

    public function tutorStacks(): HasMany
    {
        return $this->hasMany(TutorCollectibleCard::class);
    }
}
