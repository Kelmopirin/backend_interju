<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\CreateRandomNickname;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // A job percenkénti futtatása
        $schedule->job(new CreateRandomNickname)->everyMinute();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}