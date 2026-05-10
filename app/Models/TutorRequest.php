<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorRequest extends Model
{
    protected $fillable = [
        'course_id',
        'requested_by_user_id',
        'is_active',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }
    
    public function applications()
    {
        return $this->hasMany(TutorApplication::class);
    }
}
