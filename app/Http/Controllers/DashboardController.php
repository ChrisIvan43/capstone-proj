<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match($user->role) {

            'admin' => view('dashboard.admin'),

            'teacher' => view('dashboard.teacher'),

            default => view('dashboard.student')
        };
    }
}