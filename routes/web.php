<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Student\DocumentController;
use App\Http\Controllers\LoginHistoryController;
use App\Http\Controllers\Student\AIController;
use App\Http\Controllers\Student\CourseController;

/*
|--------------------------------------------------------------------------
| Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        $user = auth()->user();

        return match ($user->role) {

            'admin'   => redirect()->route('admin.dashboard'),

            'teacher' => redirect()->route('teacher.dashboard'),

            default   => redirect()->route('student.dashboard'),

        };

    })->name('dashboard');


    Route::get('/profile', [ProfileController::class,'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class,'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class,'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Student
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:student'])
    ->prefix('student')
    ->group(function () {

        Route::get('/', function () {

            return view('dashboard.student');

        })->name('student.dashboard');


        Route::resource('documents', DocumentController::class);

        Route::get('/login-history', [LoginHistoryController::class,'index'])
            ->name('student.login-history');

        Route::post('/documents/{document}/process', [AIController::class,'process'])
            ->name('student.documents.process');
            
        Route::get('/courses', [CourseController::class, 'index'])
            ->name('student.courses');

});


/*
|--------------------------------------------------------------------------
| Teacher
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:teacher'])
    ->prefix('teacher')
    ->group(function () {

        Route::get('/', function () {

            return view('dashboard.teacher');

        })->name('teacher.dashboard');

});


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/', [AdminDashboardController::class,'index'])
            ->name('admin.dashboard');


        /*
        | User Management
        */

        Route::get('/users', [UserController::class,'index'])
            ->name('admin.users');

        Route::get('/users/create', [UserController::class,'create'])
            ->name('admin.users.create');

        Route::post('/users', [UserController::class,'store'])
            ->name('admin.users.store');

        Route::get('/users/{user}/edit', [UserController::class,'edit'])
            ->name('admin.users.edit');

        Route::put('/users/{user}', [UserController::class,'update'])
            ->name('admin.users.update');

        Route::delete('/users/{user}', [UserController::class,'destroy'])
            ->name('admin.users.destroy');


        /*
        | Login History
        */

        Route::get('/login-history', [LoginHistoryController::class,'index'])
            ->name('admin.login-history');


        /*
        | Activity Logs
        */

        Route::get('/activity', [ActivityController::class,'index'])
            ->name('admin.activity');

});

require __DIR__.'/auth.php';