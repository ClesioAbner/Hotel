<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// API: aplica o idioma pedido no cabeçalho Accept-Language.
class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Locales::fromHeader($request);

        Locales::apply($locale);

        $response = $next($request);
        $response->headers->set('Content-Language', $locale);

        // Avisa as caches de que a resposta muda com o idioma pedido.
        $response->setVary('Accept-Language', replace: false);

        return $response;
    }
}
