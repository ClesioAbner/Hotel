<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

/**
 * Hotel Reina rooms, in every site language (content in database/data/rooms.php).
 * Re-running is safe: rooms are matched by slug and updated.
 */
class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = require database_path('data/rooms.php');

        foreach ($rooms as $i => $room) {
            Room::updateOrCreate(['slug' => $room['slug']], $room + [
                'image' => "images/rooms/{$room['slug']}.jpg",
                'gallery' => array_map(fn (int $n) => "images/rooms/{$room['slug']}-{$n}.jpg", [1, 2, 3]),
                'sort_order' => $i,
            ]);
        }

        // Rooms removed from the data file disappear from the site too.
        Room::whereNotIn('slug', array_column($rooms, 'slug'))->delete();
    }
}
