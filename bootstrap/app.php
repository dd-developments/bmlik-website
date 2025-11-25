<?php

use App\Console\Commands\ImportDossiers;
use App\Console\Commands\ScanSfeerbeelden;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withSchedule(function () {
        Schedule::command('sfeerbeelden:scan')
            ->hourly()
            ->withoutOverlapping();
    })
    ->withSchedule(function () {
        Schedule::command('sfeerbeelden:scan')
            ->dailyAt('03:30')
            ->withoutOverlapping();
    })
    ->withCommands([
        ImportDossiers::class,
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
