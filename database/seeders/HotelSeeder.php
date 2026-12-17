<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

// Copia os quartos de database/data/rooms.php para a base de dados.
// Pode correr várias vezes: cada quarto é reconhecido pelo slug e atualizado.
class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = require database_path('data/rooms.php');

        foreach ($rooms as $position => $room) {
            Room::updateOrCreate(
                ['slug' => $room['slug']],
                [...$room, ...$this->images($room['slug']), 'sort_order' => $position],
            );
        }

        // Um quarto retirado do ficheiro sai também do site.
        Room::whereNotIn('slug', array_column($rooms, 'slug'))->delete();
    }

    // As fotografias têm o nome do quarto: twin-room.jpg e twin-room-1.jpg a twin-room-3.jpg.
    /** @return array{image: string, gallery: list<string>} */
    private function images(string $slug): array
    {
        $path = "images/rooms/{$slug}";

        return [
            'image' => "{$path}.jpg",
            'gallery' => ["{$path}-1.jpg", "{$path}-2.jpg", "{$path}-3.jpg"],
        ];
    }
}
