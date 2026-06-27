<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    //
    protected $fillable = [
    'name',
    'email',
    'role',
    'ip_address',
    'user_agent',
    'login_time'
];
}
