<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        // Register custom Artisan commands here.
    ];

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('invites:expire')->daily();
        $schedule->command('notifications:cleanup')->weekly();
        $schedule->command('events:complete-expired')->hourly();
        $schedule->command('attendance:send-reminders')->dailyAt('08:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        if (file_exists(base_path('routes/console.php'))) {
            require base_path('routes/console.php');
        }
    }
}
