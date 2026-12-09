<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RoomController;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site — every page lives under a language prefix: /pt, /en, /es, /fr
|--------------------------------------------------------------------------
*/

// "/" → the visitor's language (remembered choice, then browser language, then Portuguese).
Route::get('/', fn (Request $request) => redirect()->route('home', ['locale' => Locales::preferred($request)]));

Route::prefix('{locale}')
    ->whereIn('locale', Locales::keys())
    ->middleware('locale')
    ->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/about-us', [PageController::class, 'about'])->name('about');
        Route::get('/spaces-events', [PageController::class, 'spaces'])->name('spaces');
        Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
        Route::get('/terms-conditions', [PageController::class, 'terms'])->name('terms');

        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

        Route::get('/contact', [ContactController::class, 'show'])->name('contact');
        Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

        Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');

        // Pages from the original template that the hotel does not have: keep old links alive.
        Route::get('/{old}/{rest?}', fn () => to_route('spaces', status: 301))
            ->where(['old' => 'wellness-spa|offers', 'rest' => '.*']);
        Route::get('/dining/{rest?}', fn () => to_route('home', status: 301))->where('rest', '.*');
    });

// Old links without a language (/rooms, /contact…) keep working: redirect to the visitor's language.
Route::get('{path}', fn (Request $request, string $path) => redirect(
    '/'.Locales::preferred($request).'/'.$path.($request->getQueryString() ? '?'.$request->getQueryString() : ''),
    301,
))
    ->where('path', '(about-us|spaces-events|privacy-policy|terms-conditions|rooms|contact|wellness-spa|dining|offers)(/.*)?');
