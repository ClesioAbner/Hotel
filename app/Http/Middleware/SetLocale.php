<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

// Aplica o idioma que vem no início do endereço (/pt, /en, /es, /fr).
// As rotas já garantem que só chegam aqui idiomas que o site tem.
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        app()->setLocale($locale);

        // A partir daqui, route() preenche o idioma sozinho.
        URL::defaults(['locale' => $locale]);

        // Os controladores não precisam de receber o idioma como argumento.
        $request->route()->forgetParameter('locale');

        // Guarda a escolha para a próxima visita.
        Cookie::queue(config('localization.cookie'), $locale, config('localization.cookie_minutes'));

        return $next($request);
    }
}
