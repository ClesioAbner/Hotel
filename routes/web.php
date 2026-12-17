<?php

use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\NewsletterController;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\RoomController;
use App\Http\Middleware\SetWebLocale;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// A raiz leva o visitante para o seu idioma.
Route::get('/', fn(Request $request) => to_route('home', ['locale' => Locales::preferred($request)]));

// Todas as páginas têm o idioma no início do endereço: /pt, /en, /es ou /fr.
Route::prefix('{locale}')
    ->whereIn('locale', Locales::keys())
    ->middleware(['throttle:pages', SetWebLocale::class])
    ->group(function () {
        Route::controller(PageController::class)->group(function () {
            Route::get('/', 'home')->name('home');
            Route::get('/about-us', 'about')->name('about');
            Route::get('/spaces-events', 'spaces')->name('spaces');
            Route::get('/privacy-policy', 'privacy')->name('privacy');
            Route::get('/terms-conditions', 'terms')->name('terms');
        });

        Route::controller(RoomController::class)->group(function () {
            Route::get('/rooms', 'index')->name('rooms.index');
            Route::get('/rooms/{room}', 'show')->name('rooms.show');
        });

        Route::get('/contact', [ContactController::class, 'show'])->name('contact');

        // Os limites "pages" e "forms" estão definidos em AppServiceProvider.
        Route::middleware('throttle:forms')->group(function () {
            Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
            Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
        });

        // Páginas do template que o hotel não tem: os links antigos levam a uma página que existe.
        Route::get('/{old}/{rest?}', fn() => to_route('spaces', status: 301))
            ->whereIn('old', ['wellness-spa', 'offers'])
            ->where('rest', '.*');
        Route::get('/dining/{rest?}', fn() => to_route('home', status: 301))->where('rest', '.*');
    });

// Endereços antigos, de quando o site ainda não tinha idiomas (/rooms, /contact…).
Route::get('/{page}/{rest?}', fn(Request $request) => redirect(Locales::localizedUrl($request), 301))
    ->whereIn('page', [
        'about-us',
        'spaces-events',
        'privacy-policy',
        'terms-conditions',
        'rooms',
        'contact',
        'wellness-spa',
        'dining',
        'offers',
    ])
    ->where('rest', '.*');
