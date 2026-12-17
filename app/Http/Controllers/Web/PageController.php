<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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
        return view('pages.spaces', ['spaces' => config('hotel.spaces')]);
    }

    public function privacy(): View
    {
        return $this->legal('privacy');
    }

    public function terms(): View
    {
        return $this->legal('terms');
    }

    // As páginas legais partilham a mesma vista. Só mudam os textos, em lang/*/legal.php.
    private function legal(string $page): View
    {
        return view('pages.legal', ['page' => $page]);
    }
}
