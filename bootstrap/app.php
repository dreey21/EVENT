<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register all your middleware aliases
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'facility.manager' => \App\Http\Middleware\CheckFacilityManagerPermission::class,
            'prevent.viewer' => \App\Http\Middleware\PreventViewerActions::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withSchedule(function ($schedule) {
        // ========================================
        // AI DASHBOARD SUMMARY SCHEDULES
        // ========================================
        
        // Generate daily dashboard summary every 6 hours
        $schedule->command('dashboard:generate-summary --period=daily')
                 ->everySixHours()
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // Generate weekly summary on Mondays at 6 AM
        $schedule->command('dashboard:generate-summary --period=weekly')
                 ->weekly()
                 ->mondays()
                 ->at('06:00')
                 ->withoutOverlapping();
        
        // Generate monthly summary on first day of month at 6 AM
        $schedule->command('dashboard:generate-summary --period=monthly')
                 ->monthly()
                 ->at('06:00')
                 ->withoutOverlapping();
        
        // ========================================
        // BOOKING NOTIFICATION SCHEDULES (User Notifications)
        // ========================================
        
        // Send post-event reminders daily at 9 AM Manila time
        $schedule->command('bookings:send-post-event-reminders')
                 ->dailyAt('09:00')
                 ->timezone('Asia/Manila')
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // Optional: Send evening reminder at 5 PM for urgent cases
        $schedule->command('bookings:send-post-event-reminders')
                 ->dailyAt('17:00')
                 ->timezone('Asia/Manila')
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // ========================================
        // ADMIN NOTIFICATION SCHEDULES
        // ========================================
        
        // Send admin notifications for upcoming events at 8 AM Manila time
        $schedule->command('bookings:notify-upcoming-events')
                 ->dailyAt('08:00')
                 ->timezone('Asia/Manila')
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // Send admin notifications for overdue requirements at 10 AM Manila time
        $schedule->command('bookings:notify-overdue-requirements')
                 ->dailyAt('10:00')
                 ->timezone('Asia/Manila')
                 ->withoutOverlapping()
                 ->runInBackground();
        
        // Clean up old read notifications (monthly on the 1st at 2 AM)
        $schedule->call(function () {
            \App\Services\AdminNotificationService::cleanupOldNotifications();
        })
        ->monthly()
        ->at('02:00')
        ->timezone('Asia/Manila')
        ->name('cleanup-old-admin-notifications')
        ->withoutOverlapping();
        
        // Optional: Additional overdue check in the afternoon
        $schedule->command('bookings:notify-overdue-requirements')
                 ->dailyAt('14:00')
                 ->timezone('Asia/Manila')
                 ->withoutOverlapping()
                 ->runInBackground();
    })
    ->create();