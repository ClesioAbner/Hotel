<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

// Loads the rooms from database/data/rooms.php. Safe to re-run: rooms are matched by slug.
class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = require database_path('data/rooms.php');

        foreach ($rooms as $i => $room) {
            Room::updateOrCreate(
                ['slug' => $room['slug']],
                $room + [
                    'image' => "images/rooms/{$room['slug']}.jpg",
                    'gallery' => array_map(fn(int $n) => "images/rooms/{$room['slug']}-{$n}.jpg", [1, 2, 3]),
                    'sort_order' => $i,
                ],
            );
        }

        // Rooms removed from the data file are removed from the site too.
        Room::whereNotIn('slug', array_column($rooms, 'slug'))->delete();
    }
}
