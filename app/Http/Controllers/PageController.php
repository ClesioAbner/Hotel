<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'rooms' => Room::ordered()->get(),
            'spaces' => config('hotel.spaces'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function spaces(): View
    {
        return view('pages.spaces', [
            'spaces' => config('hotel.spaces'),
        ]);
    }

    public function privacy(): View
    {
        return view('pages.legal', ['page' => 'privacy']);
    }

    public function terms(): View
    {
        return view('pages.legal', ['page' => 'terms']);
    }
}
