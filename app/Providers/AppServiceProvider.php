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
        // Limites por visitante e por minuto: pedidos à API e envios de formulários (site e API juntos).
        RateLimiter::for('api', fn(Request $request) => Limit::perMinute(60)->by($request->ip()));
        RateLimiter::for('forms', fn(Request $request) => Limit::perMinute(5)->by($request->ip()));
    }
}
