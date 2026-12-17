<?php

namespace Tests\Feature\Web;

use App\Models\Room;
use Tests\TestCase;

class RoomsTest extends TestCase
{
    public function test_prices_are_in_meticais(): void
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

    public function test_room_without_price_is_on_request(): void
    {
        Room::where('slug', 'twin-room')->update(['price_from' => null]);

        $this->get('/pt/rooms/twin-room')->assertOk()->assertSee(__('site.price.on_request', locale: 'pt'));
    }

    public function test_facts_appear_only_when_known(): void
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

    public function test_rooms_are_translated_into_every_language(): void
    {
        $rooms = Room::ordered()->get();
        $this->assertSame(['superior-room', 'twin-room', 'executive-lounge'], $rooms->pluck('slug')->all());

        foreach ($rooms as $room) {
            foreach (['name', 'tagline', 'description', 'guests', 'view', 'bed'] as $attribute) {
                $translations = $room->translations($attribute);

                // Uma característica opcional pode ainda não estar preenchida.
                if ($translations !== []) {
                    $this->assertEqualsCanonicalizing(
                        ['pt', 'en', 'es', 'fr'],
                        array_keys($translations),
                        "{$room->slug}: {$attribute}",
                    );
                }
            }
        }
    }
}
