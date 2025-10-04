<?php

namespace App\Console;

use App\Models\Weather;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Http;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\ClearLogFiles::class,
              \App\Console\Commands\SyncAttendanceUpdate::class,
          \App\Console\Commands\SyncAttendanceUpdate_nep::class,
          \App\Console\Commands\InsertCBCSTestdb::class,
    ];
    protected function schedule(Schedule $schedule)
    {
       
          //  $schedule->command('cache:clear-daily')->daily();
          $schedule->command('cache:clear-daily')->everyMinute(); 
         // $schedule->command('cache:clear-daily')->hourly();

         $schedule->command('logs:clear')->daily();
          $schedule->command('sync:databases')->dailyAt('02:00')->withoutOverlapping();
              $schedule->command('sync:attendance-update')->daily();
             $schedule->command('sync:attendance-update_nep')->daily();
    }
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
 
}
