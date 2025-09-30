<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\ServeLocalCommand;
class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // Register a Windows-safe local serve command
        ServeLocalCommand::class,
    ];
    protected function schedule(Schedule $schedule)
    {
        // ...
    }

    protected function commands()
    {
        // ...
    }
}
