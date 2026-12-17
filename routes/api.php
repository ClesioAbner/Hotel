<?php

use App\Http\Middleware\SetApiLocale;
use Illuminate\Support\Facades\Route;

// A versão vem no endereço: /api/v1/rooms.
// Só uma mudança que parta quem já usa a API (retirar ou mudar um campo) pede uma versão nova.
// Nesse caso, criar routes/api/v2.php e manter a v1 a funcionar até ser retirada com aviso.
Route::middleware(SetApiLocale::class)->group(function () {
    Route::prefix('v1')->name('api.v1.')->group(base_path('routes/api/v1.php'));
});
