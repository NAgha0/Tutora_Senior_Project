<?php

use App\Http\Middleware\ChairCourseAccess;
use App\Http\Middleware\ProcessDueTutoringSessions;
use App\Http\Middleware\StudentOnly;
use App\Http\Middleware\TutorOnly;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('sessions:complete-finished')->everyMinute();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', [
            ProcessDueTutoringSessions::class,
        ]);

        $middleware->alias([
            'chairCourse' => ChairCourseAccess::class,
            'studentOnly' => StudentOnly::class,
            'tutorOnly' => TutorOnly::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
