<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ServeLocalCommand extends Command
{
    // Accept both arguments and options so `php artisan serve`,
    // `php artisan serve 127.0.0.1 8000`, and
    // `php artisan serve --host=127.0.0.1 --port=8000` all work.
    protected $signature = 'serve {host?} {port?} {--host=} {--port=}';
    protected $description = 'Serve the application using PHP built-in server (Windows-friendly)';

    public function handle()
    {
    // Prefer options over arguments; fall back to defaults
    $host = $this->option('host') ?: $this->argument('host') ?: '127.0.0.1';
    $port = $this->option('port') ?: $this->argument('port') ?: '8000';

        $this->info("Starting PHP built-in server on http://{$host}:{$port}");

        $cmd = "php -S {$host}:{$port} -t public";

        if (PHP_OS_FAMILY === 'Windows') {
            // Use Start-Process to avoid signals issues
            pclose(popen("start /B php -S {$host}:{$port} -t public", 'r'));
            $this->info('PHP server started (background)');
            return 0;
        }

        // For non-Windows, run the php built-in server in the foreground
        passthru($cmd);
        return 0;
    }
}
