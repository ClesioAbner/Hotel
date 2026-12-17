<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Room;
use Database\Seeders\HotelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(HotelSeeder::class);
    }

    public static function pages(): array
    {
        return [
            'home' => ['/pt', 'Uma estadia digna de um rei'],
            'about' => ['/pt/about-us', 'No Hotel Reina, cada detalhe importa.'],
            'rooms' => ['/pt/rooms', 'Executivo Lounge'],
            'room' => ['/pt/rooms/superior-room', 'Quarto Superior'],
            'spaces' => ['/pt/spaces-events', 'Organizamos mini eventos na lagoa'],
            'contact' => ['/pt/contact', 'Como podemos ajudar?'],
            'privacy' => ['/pt/privacy-policy', 'O que recolhemos'],
            'terms' => ['/pt/terms-conditions', 'só ficam garantidas após confirmação'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $url, string $text): void
    {
        $this->get($url)->assertOk()->assertSee($text, false);
    }

    public function test_home_keeps_the_template_layout_with_hotel_reina_content(): void
    {
        $this->get('/pt')
            ->assertOk()
            ->assertSeeInOrder(
                [
                    'class="hero', // banner
                    'welcome__text',
                    'Estrategicamente localizado na Avenida de Moçambique', // about Hotel Reina
                    'welcome__side',
                    'welcome__logo',
                    'HOTEL REINA', // logo on top
                    'reservas@hotelreina.co.mz',
                    '+258 87 450 4466',
                    'Kumbeza, Marracuene, Moçambique', // then contacts
                    'class="banner',
                    'Ver todos os quartos', // rooms banner
                    'data-carousel',
                    'Momentos Únicos na Lagoa', // spaces carousel
                    'offer-card',
                    'Quarto Superior', // three centred cards
                ],
                false,
            );
    }

    public function test_site_shows_only_hotel_reina_content(): void
    {
        foreach (
            ['/pt', '/pt/about-us', '/pt/rooms', '/pt/spaces-events', '/en', '/en/rooms/executive-lounge']
            as $url
        ) {
            $response = $this->get($url)->assertOk();

            foreach (
                ['Léman', 'Genebra', 'Geneva', 'Alpes', 'Alps', 'CHF', '1923', 'Beaumont', 'Aurélion', 'sommelier']
                as $template
            ) {
                $response->assertDontSee($template);
            }
        }
    }

    public function test_room_prices_are_in_meticais(): void
    {
        $this->get('/pt/rooms')
            ->assertOk()
            ->assertSeeInOrder([
                'Quarto Superior',
                $this->price('desde 4 000 MT'),
                'Quarto Twin',
                $this->price('desde 5 000 MT'),
                'Executivo Lounge',
                $this->price('desde 12 000 MT'),
            ]);

        $this->get('/en/rooms')->assertOk()->assertSee($this->price('from 12,000 MT'));
    }

    public function test_room_facts_appear_only_when_known(): void
    {
        $this->get('/pt/rooms/twin-room')->assertOk()->assertSee('2 camas individuais')->assertSee('facts-band', false);
        $this->get('/pt/rooms/superior-room')
            ->assertOk()
            ->assertDontSee('facts-band', false)
            ->assertDontSee('Comodidades');
    }

    public function test_rooms_page_keeps_the_template_tabs(): void
    {
        $this->get('/pt/rooms')
            ->assertOk()
            ->assertSeeInOrder(
                [
                    'role="tablist"',
                    '>Quartos</button>',
                    '>Executivo</button>',
                    'id="panel-room"',
                    'Quarto Superior',
                    'Quarto Twin',
                    'id="panel-executive"',
                    'Executivo Lounge',
                ],
                false,
            );
        $this->get('/en/rooms')->assertOk()->assertSee('>Executive</button>', false);
    }

    public function test_unknown_room_is_404(): void
    {
        $this->get('/pt/rooms/does-not-exist')->assertNotFound();
    }

    public function test_pages_the_hotel_does_not_have_redirect(): void
    {
        $this->get('/pt/wellness-spa')->assertStatus(301)->assertRedirect('/pt/spaces-events');
        $this->get('/en/offers/lake-escape')->assertStatus(301)->assertRedirect('/en/spaces-events');
        $this->get('/fr/dining/doree')->assertStatus(301)->assertRedirect('/fr');
    }

    public function test_contact_reason_can_be_preselected(): void
    {
        $this->get('/pt/contact?reason=lagoon')
            ->assertOk()
            ->assertSee('<option value="lagoon" selected>Mini evento na lagoa</option>', false);
    }

    public function test_contact_form_validates_in_the_page_language(): void
    {
        $this->post('/pt/contact', [])->assertSessionHasErrors([
            'first_name' => 'O campo nome é obrigatório.',
            'reason' => 'O campo motivo do contacto é obrigatório.',
        ]);

        $this->post('/en/contact', [])->assertSessionHasErrors([
            'reason' => 'The reason for enquiry field is required.',
        ]);

        $this->post('/en/contact', ['reason' => 'spa'])->assertSessionHasErrors('reason'); // removed option

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_stores_message_with_its_language(): void
    {
        $this->post('/fr/contact', [
            'first_name' => 'Claire',
            'last_name' => 'Martin',
            'email' => 'claire@example.com',
            'reason' => 'room',
            'message' => 'Deux nuits en mai, s’il vous plaît.',
        ])
            ->assertRedirect(url('/fr/contact') . '#contactform')
            ->assertSessionHas('contact_sent');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'claire@example.com',
            'reason' => 'room',
            'locale' => 'fr',
        ]);
    }

    public function test_contact_honeypot_discards_bots(): void
    {
        $this->post('/en/contact', [
            'first_name' => 'Bot',
            'last_name' => 'Bot',
            'email' => 'bot@example.com',
            'reason' => 'general',
            'message' => 'spam',
            'website' => 'http://spam.example',
        ])->assertRedirect();

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_newsletter_subscription_is_unique_per_email(): void
    {
        $this->from('/es')
            ->post('/es/newsletter', ['name' => 'Jane', 'email' => 'Jane@Example.com'])
            ->assertRedirect(url('/es') . '#newsletter');
        $this->from('/en')
            ->post('/en/newsletter', ['name' => 'Jane S.', 'email' => 'jane@example.com'])
            ->assertRedirect(url('/en') . '#newsletter');

        $this->assertSame(1, NewsletterSubscriber::count());
        $this->assertSame('Jane S.', NewsletterSubscriber::first()->name);
        $this->assertSame('en', NewsletterSubscriber::first()->locale);
    }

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
        $this->get("/$locale/rooms/executive-lounge")
            ->assertOk()
            ->assertSee('<html lang="' . $htmlLang . '">', false)
            ->assertSee("<title>$name | Hotel Reina</title>", false) // translated database content
            ->assertSee($nav, false) // translated interface text
            ->assertSee($this->price($price))
            ->assertCookie('locale', $locale, false);
    }

    public function test_language_switcher_links_to_the_same_page_in_every_language(): void
    {
        $response = $this->get('/pt/rooms/twin-room')->assertOk();

        foreach (['pt' => 'Português', 'en' => 'English', 'es' => 'Español', 'fr' => 'Français'] as $locale => $name) {
            $response
                ->assertSee('href="' . url("/$locale/rooms/twin-room") . '" hreflang', false)
                ->assertSee('images/flags/', false)
                ->assertSee($name);
        }

        $response->assertSee(
            '<link rel="alternate" hreflang="x-default" href="' . url('/rooms/twin-room') . '">',
            false,
        );
    }

    public function test_root_redirects_to_the_browser_language(): void
    {
        $this->get('/', ['Accept-Language' => 'fr-CH,fr;q=0.9,en;q=0.8'])->assertRedirect('/fr');
        $this->get('/', ['Accept-Language' => 'de-DE,de;q=0.9'])->assertRedirect('/pt'); // unsupported → default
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
        $flatten = function (array $items, string $prefix = '') use (&$flatten): array {
            $keys = [];
            foreach ($items as $key => $value) {
                $keys =
                    is_array($value) && !array_is_list($value)
                        ? [...$keys, ...$flatten($value, "$prefix$key.")]
                        : [...$keys, "$prefix$key"];
            }

            return $keys;
        };

        foreach (glob(lang_path('en/*.php')) as $file) {
            $group = basename($file);
            if ($group === 'validation.php') {
                // Validation messages fall back to Laravel's English ones.
                continue;
            }
            $expected = $flatten(require $file);

            foreach (['pt', 'es', 'fr'] as $locale) {
                $path = lang_path("$locale/$group");
                $this->assertFileExists($path);
                $this->assertEqualsCanonicalizing(
                    $expected,
                    $flatten(require $path),
                    "lang/$locale/$group differs from lang/en/$group",
                );
            }
        }
    }

    public function test_rooms_exist_in_every_language(): void
    {
        $this->assertSame(['superior-room', 'twin-room', 'executive-lounge'], Room::ordered()->pluck('slug')->all());

        foreach (Room::all() as $room) {
            foreach ((fn() => $this->translatable)->call($room) as $attribute) {
                $values = $room->translations($attribute);
                if ($values === []) {
                    continue; // optional fact not published yet
                }
                $this->assertEqualsCanonicalizing(
                    ['pt', 'en', 'es', 'fr'],
                    array_keys($values),
                    "{$room->slug}: $attribute",
                );
            }
        }
    }

    // Prices are printed with typographic spaces: "4\u{202F}000\u{00A0}MT".
    private function price(string $text): string
    {
        return str_replace(' MT', "\u{00A0}MT", preg_replace('/(\d) (\d)/', "\$1\u{202F}\$2", $text));
    }
}
