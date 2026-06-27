<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $students = User::where('role', 'student')->count();

        $teachers = User::where('role', 'teacher')->count();

        $admins = User::where('role', 'admin')->count();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        $monthlyUsers = User::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'students',
            'teachers',
            'admins',
            'recentUsers',
            'monthlyUsers'
        ));
    }
}