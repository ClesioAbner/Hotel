<?php

namespace Tests\Feature\Web;

use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LanguagesTest extends TestCase
{
    /** @return array<string, array{string, string, string, string, string}> */
    public static function languages(): array
    {
        return [
            'pt' => ['pt', 'pt-MZ', 'Executivo Lounge', 'Espaços &amp; Eventos', 'desde 12 000 MT'],
            'en' => ['en', 'en-GB', 'Executive Lounge', 'Spaces &amp; Events', 'from 12,000 MT'],
            'es' => ['es', 'es-ES', 'Executive Lounge', 'Espacios &amp; Eventos', 'desde 12.000 MT'],
            'fr' => ['fr', 'fr-FR', 'Executive Lounge', 'Espaces &amp; Événements', 'à partir de 12 000 MT'],
        ];
    }

    #[DataProvider('languages')]
    public function test_room_page_is_fully_translated(
        string $locale,
        string $htmlLang,
        string $name,
        string $nav,
        string $price,
    ): void {
        $this->get("/{$locale}/rooms/executive-lounge")
            ->assertOk()
            ->assertSee("<html lang=\"{$htmlLang}\">", false)
            ->assertSee("<title>{$name} | Hotel Reina</title>", false)
            ->assertSee($nav, false)
            ->assertSee($this->price($price))
            ->assertCookie('locale', $locale, false);
    }

    public function test_switcher_links_to_the_same_page_in_every_language(): void
    {
        $response = $this->get('/pt/rooms/twin-room')->assertOk()->assertSee('images/flags/', false);

        foreach (['pt' => 'Português', 'en' => 'English', 'es' => 'Español', 'fr' => 'Français'] as $locale => $name) {
            $response->assertSee('href="' . url("/{$locale}/rooms/twin-room") . '" hreflang', false)->assertSee($name);
        }
    }

    public function test_search_engines_get_an_address_without_language(): void
    {
        foreach (['/pt' => '', '/pt/rooms/twin-room' => '/rooms/twin-room'] as $page => $unprefixed) {
            $this->get($page)
                ->assertOk()
                ->assertSee('<link rel="alternate" hreflang="x-default" href="' . url($unprefixed) . '">', false);
        }
    }

    public function test_root_redirects_to_the_browser_language(): void
    {
        $this->get('/', ['Accept-Language' => 'fr-CH,fr;q=0.9,en;q=0.8'])->assertRedirect('/fr');

        // O site não existe em alemão: abre em português.
        $this->get('/', ['Accept-Language' => 'de-DE,de;q=0.9'])->assertRedirect('/pt');
    }

    public function test_remembered_language_wins_over_the_browser(): void
    {
        $this->withUnencryptedCookie('locale', 'es')
            ->get('/', ['Accept-Language' => 'en-GB'])
            ->assertRedirect('/es');
    }

    public function test_old_urls_redirect_permanently_to_a_language(): void
    {
        $this->get('/rooms/twin-room?x=1', ['Accept-Language' => 'en'])
            ->assertStatus(301)
            ->assertRedirect('/en/rooms/twin-room?x=1');
    }

    public function test_unsupported_language_is_404(): void
    {
        $this->get('/de/rooms')->assertNotFound();
    }

    public function test_every_language_has_the_same_translation_keys(): void
    {
        foreach (glob(lang_path('en/*.php')) as $file) {
            $name = basename($file);

            // As mensagens de validação em falta usam as inglesas do Laravel.
            if ($name === 'validation.php') {
                continue;
            }

            foreach (['pt', 'es', 'fr'] as $locale) {
                $this->assertEqualsCanonicalizing(
                    $this->translationKeys($file),
                    $this->translationKeys(lang_path("{$locale}/{$name}")),
                    "lang/{$locale}/{$name} não tem as mesmas chaves que lang/en/{$name}",
                );
            }
        }
    }

    /** @return list<string> */
    private function translationKeys(string $file): array
    {
        return array_keys(Arr::dot(require $file));
    }
}
