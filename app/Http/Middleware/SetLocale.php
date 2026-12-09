<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

// Applies the {locale} URL prefix: sets the app language, lets route() fill
// in the current locale on its own and remembers the choice in a cookie.
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $locale = $route->parameter('locale');

        if (! Locales::isSupported($locale)) {
            abort(404);
        }

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        // Controllers read the language from app()->getLocale(), not from their arguments.
        $route->forgetParameter('locale');

        Cookie::queue(config('localization.cookie'), $locale, config('localization.cookie_minutes'));

        return $next($request);
    }
}
