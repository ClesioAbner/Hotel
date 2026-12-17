<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category')->default('room'); // separador na página dos quartos: room | executive
            $table->unsignedInteger('price_from')->nullable(); // em meticais; null = preço sob consulta

            // Textos em JSON, com uma versão por idioma.
            $table->json('name');
            $table->json('tagline');
            $table->json('description');

            // Características opcionais: só aparecem no site quando preenchidas.
            $table->json('guests')->nullable();
            $table->string('size')->nullable();
            $table->json('view')->nullable();
            $table->json('bed')->nullable();
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->json('amenities')->nullable(); // chaves de lang/*/site.php (amenities.items)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('reason');
            $table->text('message');
            $table->string('locale', 5)->nullable(); // idioma em que o visitante escreveu
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('locale', 5)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('rooms');
    }
};
