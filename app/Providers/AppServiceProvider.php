<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Event;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, function ($event) {

            LoginHistory::create([

                'name' => $event->user->name,

                'email' => $event->user->email,

                'role' => $event->user->role,

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

                'login_time' => now(),

            ]);

        });
    }
}
