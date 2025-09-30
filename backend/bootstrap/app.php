<?php

use Illuminate\Foundation\Application;

$app = new Application(dirname(__DIR__));

// Bind important interfaces the framework expects
$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    // Newer Laravel versions expect the Debug exception handler contract
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

// Provide the 'files' binding which some packages expect during boot
$app->singleton('files', function () {
    return new Illuminate\Filesystem\Filesystem();
});

return $app;
