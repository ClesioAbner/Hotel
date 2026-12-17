<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__ . '/../routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        // O cookie do idioma não guarda nada secreto, por isso não precisa de ser cifrado.
        $middleware->encryptCookies(except: ['locale']);
    })
    ->withExceptions()
    ->create();
