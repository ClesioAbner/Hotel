<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('rooms.index', ['rooms' => Room::ordered()->get()]);
    }

    public function show(Room $room): View
    {
        return view('rooms.show', [
            'room' => $room,
            'others' => Room::ordered()->whereKeyNot($room)->get(),
        ]);
    }
}
