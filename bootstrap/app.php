<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__ . '/../routes/web.php', api: __DIR__ . '/../routes/api.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        // O cookie do idioma não guarda nada secreto, por isso não precisa de ser cifrado.
        $middleware->encryptCookies(except: ['locale']);

        // O limite "api" está definido em AppServiceProvider.
        $middleware->throttleApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Na API, os erros são sempre em JSON, mesmo que o pedido não o diga.
        $exceptions->shouldRenderJsonWhen(fn(Request $request) => $request->is('api/*') || $request->expectsJson());

        // A mensagem normal do Laravel mostraria nomes de classes internas.
        $exceptions->render(
            fn(NotFoundHttpException $exception, Request $request) => $request->is('api/*')
                ? response()->json(['message' => 'Not found.'], 404)
                : null,
        );
    })
    ->create();
