<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $students = User::where('role', 'student')->count();

        $teachers = User::where('role', 'teacher')->count();

        $admins = User::where('role', 'admin')->count();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::latest()
            ->take(5)
            ->get();
        
        $storageUsed = round(
            (disk_total_space("C:") - disk_free_space("C:"))
            / 1024 / 1024 / 1024,
            2
        );

        $diskTotal = round(
            disk_total_space("C:")
            /1024/1024/1024,
            2
        );

        $databaseStatus = "Online";

        $monthlyUsers = [];

        for ($i = 5; $i >= 0; $i--) {

            $month = Carbon::now()->subMonths($i);

            $monthlyUsers[] = User::whereYear(
                'created_at',
                $month->year
            )
            ->whereMonth(
                'created_at',
                $month->month
            )
            ->count();
        }

        $chartLabels = [];

        for ($i = 5; $i >= 0; $i--) {

            $chartLabels[] = Carbon::now()
                ->subMonths($i)
                ->format('M');
        }

        return view('dashboard.admin', compact(
            'totalUsers',
            'students',
            'teachers',
            'admins',
            'recentUsers',
            'recentLogs',
            'storageUsed',
            'diskTotal',
            'databaseStatus',
            'monthlyUsers',
            'chartLabels',
        ));
    }
}