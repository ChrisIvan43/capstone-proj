<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'category',
        'level',
        'duration',
        'is_active',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('progress')
                    ->withTimestamps();
    }
}