<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;

class LoginHistoryController extends Controller
{
    public function index()
    {
        $histories = LoginHistory::latest()->paginate(20);

        return view('student.login-history', compact('histories'));
    }
}