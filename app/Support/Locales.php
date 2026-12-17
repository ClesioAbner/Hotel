<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// The site's languages, as configured in config/localization.php.
class Locales
{
    /** @return array<string, array{name: string, flag: string, hreflang: string, og: string}> */
    public static function all(): array
    {
        return config('localization.locales');
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function default(): string
    {
        return self::keys()[0];
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && array_key_exists($locale, self::all());
    }

    /** @return array{name: string, flag: string, hreflang: string, og: string} */
    public static function current(): array
    {
        return self::all()[app()->getLocale()] ?? self::all()[self::default()];
    }

    // Language for a visitor arriving without one in the URL:
    // remembered choice (cookie), then browser language, then the default.
    public static function preferred(Request $request): string
    {
        $cookie = $request->cookie(config('localization.cookie'));
        if (self::isSupported($cookie)) {
            return $cookie;
        }

        foreach ($request->getLanguages() as $language) {
            $short = strtolower(substr($language, 0, 2));
            if (self::isSupported($short)) {
                return $short;
            }
        }

        return self::default();
    }

    // URL of the current page in another language, or that language's home page
    // when the page has no named route (an error page, for example).
    // Visitors keep the query string (?reason=room stays selected); hreflang
    // alternates drop it because they must be canonical URLs.
    public static function switchUrl(string $locale, bool $withQuery = true): string
    {
        $route = Route::current();

        if ($route?->getName() && Route::has($route->getName()) && !request()->isMethod('post')) {
            $query = $withQuery ? request()->query() : [];

            return route($route->getName(), [...$route->parameters(), 'locale' => $locale]) .
                ($query ? '?' . http_build_query($query) : '');
        }

        return route('home', ['locale' => $locale]);
    }
}
