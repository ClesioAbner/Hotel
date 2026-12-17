<?php

namespace Tests\Feature\Web;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    /** @return array<string, array{string, string}> */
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
                    // Banner
                    'class="hero',
                    // Apresentação do hotel, com o logótipo por cima dos contactos
                    'welcome__text',
                    'Estrategicamente localizado na Avenida de Moçambique',
                    'welcome__side',
                    'welcome__logo',
                    'HOTEL REINA',
                    'reservas@hotelreina.co.mz',
                    '+258 87 450 4466',
                    'Kumbeza, Marracuene, Moçambique',
                    // Faixa dos quartos
                    'class="banner',
                    'Ver todos os quartos',
                    // Carrossel dos espaços
                    'data-carousel',
                    'Momentos Únicos na Lagoa',
                    // Três cartões centrados
                    'offer-card',
                    'Quarto Superior',
                ],
                false,
            );
    }

    public function test_site_shows_only_hotel_reina_content(): void
    {
        $templateWords = [
            'Léman',
            'Genebra',
            'Geneva',
            'Alpes',
            'Alps',
            'CHF',
            '1923',
            'Beaumont',
            'Aurélion',
            'sommelier',
        ];

        foreach (
            ['/pt', '/pt/about-us', '/pt/rooms', '/pt/spaces-events', '/en', '/en/rooms/executive-lounge']
            as $url
        ) {
            $this->get($url)->assertOk()->assertDontSee($templateWords);
        }
    }

    public function test_pages_the_hotel_does_not_have_redirect(): void
    {
        $this->get('/pt/wellness-spa')->assertStatus(301)->assertRedirect('/pt/spaces-events');
        $this->get('/en/offers/lake-escape')->assertStatus(301)->assertRedirect('/en/spaces-events');
        $this->get('/fr/dining/doree')->assertStatus(301)->assertRedirect('/fr');
    }
}
