<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [

    'user_id',

    'title',

    'original_name',

    'file_name',

    'file_type',

    'file_size',

    'path',

    'status',

    'content',

    'summary',

    'ai_status',

];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}