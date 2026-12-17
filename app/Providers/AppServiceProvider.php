<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // No servidor, todos os links do site usam HTTPS.
        URL::forceHttps($this->app->isProduction());

        $this->configureRateLimits();
    }

    // Número máximo de pedidos por visitante (endereço IP). Quem passa o limite recebe o erro 429.
    private function configureRateLimits(): void
    {
        RateLimiter::for('pages', fn(Request $request) => Limit::perMinute(120)->by($request->ip()));
        RateLimiter::for('api', fn(Request $request) => Limit::perMinute(60)->by($request->ip()));

        // Formulários do site e da API juntos: trava os envios seguidos e também os espaçados.
        RateLimiter::for(
            'forms',
            fn(Request $request) => [
                Limit::perMinute(5)->by("minute:{$request->ip()}"),
                Limit::perHour(30)->by("hour:{$request->ip()}"),
            ],
        );
    }
}
