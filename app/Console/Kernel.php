<?php

namespace App\Console;

use App\Jobs\ReleaseExpiredBookingSlots;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new ReleaseExpiredBookingSlots)
            ->everyMinute()
            ->name('release-expired-bookings')
            ->onOneServer();

        $schedule->command('tinker --execute="
            \App\Models\BookingStatusHistory::where(\'created_at\', \'<\', now()->subDays(90))->delete();
        "')
            ->daily()
            ->at('02:00')
            ->name('cleanup-old-histories')
            ->onOneServer();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
