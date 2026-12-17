<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Cada visitante pode enviar, no máximo, 5 formulários por minuto.
        RateLimiter::for('forms', fn(Request $request) => Limit::perMinute(5)->by($request->ip()));
    }
}
