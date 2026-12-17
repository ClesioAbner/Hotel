<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

// Site: aplica o idioma que vem no início do endereço (/pt, /en, /es, /fr).
// As rotas já garantem que só chegam aqui idiomas que o site tem.
class SetWebLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        Locales::apply($locale);

        // Os controladores não precisam de receber o idioma como argumento.
        $request->route()->forgetParameter('locale');

        // Guarda a escolha para a próxima visita.
        Cookie::queue(config('localization.cookie'), $locale, config('localization.cookie_minutes'));

        return $next($request);
    }
}
