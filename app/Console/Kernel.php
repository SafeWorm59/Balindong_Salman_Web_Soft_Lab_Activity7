<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('backup:run')
                 ->dailyAt('02:00')
                 ->withoutOverlapping()
                 ->onFailure(function () {
                     // Send notification
                 });

        $schedule->command('backup:clean')
                 ->dailyAt('03:00')
                 ->withoutOverlapping();

        $schedule->call(function () {
            // Cancel pending orders >24h
            Order::where('status', 'pending')
                 ->where('created_at', '<', now()->subDay())
                 ->update(['status' => 'cancelled']);
        })->hourly()
          ->withoutOverlapping()
          ->name('order:cleanup-pending');

        $schedule->command('queue:prune-failed --hours=48')
                 ->daily();

        $schedule->command('log:clean')
                 ->weekly()
                 ->withoutOverlapping();

        $schedule->call(function () {
            // Prune old notifications
        })->weekly();

        $schedule->command('model::prune', ['--model' => Review::class])
                 ->weekly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
