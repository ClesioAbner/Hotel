<?php

namespace Tests\Feature\Api\V1;

use App\Models\Room;
use Tests\TestCase;

class RoomsTest extends TestCase
{
    public function test_lists_the_rooms_in_order(): void
    {
        $this->get('/api/v1/rooms')
            ->assertOk()
            ->assertJsonPath('data.*.slug', ['superior-room', 'twin-room', 'executive-lounge']);
    }

    // Quem usa a API conta com estes campos: se este teste falhar, a mudança pede uma versão nova.
    public function test_room_keeps_the_version_1_format(): void
    {
        $this->getJson('/api/v1/rooms/twin-room', ['Accept-Language' => 'en'])
            ->assertOk()
            ->assertExactJsonStructure([
                'data' => [
                    'slug',
                    'category',
                    'name',
                    'tagline',
                    'description',
                    'price' => ['from', 'currency', 'label'],
                    'guests',
                    'size',
                    'view',
                    'bed',
                    'image',
                    'gallery',
                    'links' => ['self', 'page'],
                ],
            ])
            ->assertJsonPath('data.name', 'Twin Room')
            ->assertJsonPath('data.price.from', 5000)
            ->assertJsonPath('data.price.label', $this->price('from 5,000 MT'))
            ->assertJsonPath('data.links.self', url('/api/v1/rooms/twin-room'))
            ->assertJsonPath('data.links.page', url('/en/rooms/twin-room'));
    }

    public function test_room_without_price_is_null(): void
    {
        Room::where('slug', 'twin-room')->update(['price_from' => null]);

        $this->get('/api/v1/rooms/twin-room')->assertOk()->assertJsonPath('data.price.from', null);
    }
}
