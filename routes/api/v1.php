<?php

use App\Http\Controllers\Api\V1\ContactMessageController;
use App\Http\Controllers\Api\V1\NewsletterSubscriberController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\SpaceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('rooms', RoomController::class)->only(['index', 'show']);
Route::apiResource('spaces', SpaceController::class)->only('index');

Route::middleware('throttle:forms')->group(function () {
    Route::apiResource('contact-messages', ContactMessageController::class)->only('store');
    Route::apiResource('newsletter-subscribers', NewsletterSubscriberController::class)->only('store');
});
