<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category')->default('room'); // tab on the rooms page: room | executive
            $table->json('name'); // translatable
            $table->unsignedInteger('price_from')->nullable(); // MT; null = price on request
            $table->json('tagline'); // translatable
            $table->json('description'); // translatable
            // Optional facts, shown only when known. Translatable except size.
            $table->json('guests')->nullable();
            $table->string('size')->nullable();
            $table->json('view')->nullable();
            $table->json('bed')->nullable();
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->json('amenities')->nullable(); // amenity keys (lang/*/site.php → amenities.items)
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
            $table->string('locale', 5)->nullable(); // language the visitor used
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
