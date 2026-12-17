<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Idiomas do site, definidos em config/localization.php.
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

    public static function isSupported(mixed $locale): bool
    {
        return in_array($locale, self::keys(), true);
    }

    // Dados do idioma da página.
    /** @return array{name: string, flag: string, hreflang: string, og: string} */
    public static function current(): array
    {
        return self::all()[app()->getLocale()] ?? self::all()[self::default()];
    }

    // Idioma para quem chega sem um no endereço:
    // o último escolhido, depois os do navegador e, por fim, o idioma por omissão.
    public static function preferred(Request $request): string
    {
        $browserLanguages = array_map(fn(string $language) => substr($language, 0, 2), $request->getLanguages());

        return collect([$request->cookie(config('localization.cookie')), ...$browserLanguages])->first(
            fn(mixed $locale) => self::isSupported($locale),
            self::default(),
        );
    }

    // Endereço desta página noutro idioma. Se a página não tiver uma rota com nome
    // (uma página de erro, por exemplo), devolve o início do site nesse idioma.
    // withQuery mantém o que vem depois do "?"; os links para motores de busca não o devem ter.
    public static function switchUrl(string $locale, bool $withQuery = true): string
    {
        $route = Route::current();

        if (!$route?->getName() || request()->isMethod('post')) {
            return route('home', ['locale' => $locale]);
        }

        $url = route($route->getName(), [...$route->parameters(), 'locale' => $locale]);

        return $withQuery ? self::withQuery($url, request()) : $url;
    }

    // Endereço desta página sem idioma. Quem o abre é levado para o seu idioma.
    public static function unprefixedUrl(): string
    {
        return url(Str::chopStart(request()->path() . '/', app()->getLocale() . '/'));
    }

    // Converte um endereço antigo, sem idioma (/rooms), no do idioma do visitante (/pt/rooms).
    public static function localizedUrl(Request $request): string
    {
        return self::withQuery(url(self::preferred($request) . $request->getPathInfo()), $request);
    }

    private static function withQuery(string $url, Request $request): string
    {
        return $request->query() ? $url . '?' . http_build_query($request->query()) : $url;
    }
}
