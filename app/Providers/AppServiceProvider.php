<?php

namespace App\Providers;

use App\Models\TutoringSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('layouts.app', function ($view) {
            $pendingNoShowWarningSession = null;

            if (Auth::check()) {
                $user = Auth::user();

                if (
                    ($user->isTutor() || $user->isStudent()) &&
                    Schema::hasColumns('tutoring_sessions', [
                        'no_show_user_id',
                        'no_show_reported_at',
                        'no_show_warning_seen_at',
                    ])
                ) {
                    $pendingNoShowWarningSession = TutoringSession::query()
                        ->where('no_show_user_id', $user->id)
                        ->whereNotNull('no_show_reported_at')
                        ->whereNull('no_show_warning_seen_at')
                        ->latest('no_show_reported_at')
                        ->first();
                }
            }

            $view->with('pendingNoShowWarningSession', $pendingNoShowWarningSession);
        });
    }
}
