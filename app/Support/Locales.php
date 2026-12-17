<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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

    // Põe a aplicação neste idioma. A partir daqui, route() preenche o idioma sozinho.
    public static function apply(string $locale): void
    {
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);
    }

    // Idioma para quem chega ao site sem um no endereço:
    // o último escolhido ou, na primeira visita, o do navegador.
    public static function preferred(Request $request): string
    {
        $remembered = $request->cookie(config('localization.cookie'));

        return self::isSupported($remembered) ? $remembered : self::fromHeader($request);
    }

    // Idioma de uma página de erro. O erro pode acontecer antes de o idioma ser aplicado.
    public static function forErrorPage(Request $request): string
    {
        $prefix = $request->segment(1);

        return self::isSupported($prefix) ? $prefix : self::preferred($request);
    }

    // Primeiro idioma do cabeçalho Accept-Language que o site tem, ou o idioma por omissão.
    public static function fromHeader(Request $request): string
    {
        $languages = array_map(fn(string $language) => substr($language, 0, 2), $request->getLanguages());

        return array_values(array_intersect($languages, self::keys()))[0] ?? self::default();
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
