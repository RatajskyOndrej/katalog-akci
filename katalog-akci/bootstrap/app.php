<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Nastavení hlavní aplikace, webových rout a zpracování chyb.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Používáme výchozí webový middleware Laravelu (session, CSRF).
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Výchozí zpracování výjimek.
    })
    ->create();
