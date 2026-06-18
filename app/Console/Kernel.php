<?php

namespace App\Console;

use App\Console\Commands\AutoMergePR;
use App\Console\Commands\ChangeStatusToCompleted;
use App\Console\Commands\CheckIfMore15MinToDelete;
use App\Console\Commands\CheckIfNotPayToSendNotification;
use App\Console\Commands\CheckOfferStatus;
use App\Console\Commands\CheckPandingPaymentToDelete;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

    protected $commands = [
        ChangeStatusToCompleted::class,
        AutoMergePR::class,
        CheckIfNotPayToSendNotification::class,
        CheckIfMore15MinToDelete::class,
        CheckPandingPaymentToDelete::class,
        CheckOfferStatus::class

    ];
    
    protected function schedule(Schedule $schedule)
    {
         $schedule->command('ChangeStatusToCompleted')->everyMinute();
         $schedule->command('CheckIfMore15MinToDelete')->everyFifteenMinutes();
         $schedule->command('CheckIfNotPayToSendNotification')->daily();
         $schedule->command('CheckOfferStatus')->everyMinute();
         $schedule->command('CheckPandingPaymentToDelete')->everyMinute();

    }

   
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
