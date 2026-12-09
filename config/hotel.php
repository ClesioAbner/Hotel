<?php

/*
|--------------------------------------------------------------------------
| Hotel Reina — hotel facts and page structure
|--------------------------------------------------------------------------
| Only facts and structure live here (contacts, images, order). Every text
| the visitor reads is translated in lang/{pt,en,es,fr}/*.php; rooms live
| in the database (database/data/rooms.php → HotelSeeder).
|
| Source: the hotel's official site https://hotelreina.co.mz and its
| listing on welela.co.mz. Nothing here is invented: when the hotel
| publishes more (restaurant, capacities, check-in times…), add it.
*/

return [

    'name' => 'HOTEL REINA',
    'short_name' => 'Hotel Reina',
    'stars' => 3,
    'experience_years' => 11, // "11 Anos de Experiência" on hotelreina.co.mz
    'currency' => 'MT',

    'email' => 'reservas@hotelreina.co.mz',
    'phone' => '+258 87 450 4466',
    'whatsapp' => '258874504466',
    'city' => 'Kumbeza, Marracuene, Moçambique',
    'address' => ['Av. de Moçambique n.º 1718, Kumbeza', 'Marracuene, Moçambique'],
    'map_url' => 'https://www.google.com/maps/search/?api=1&query=Hotel+Reina+Av.+de+Mo%C3%A7ambique+1718+Kumbeza+Marracuene',

    'socials' => [
        'Instagram' => 'https://www.instagram.com/hotel_reina/',
        'Facebook' => 'https://www.facebook.com/hotelreinamaputo',
        'WhatsApp' => 'https://wa.me/258874504466',
    ],

    // Main navigation: route name => label key in lang/*/site.php (site.nav.*)
    'navigation' => [
        'home' => 'home',
        'about' => 'about',
        'rooms.index' => 'rooms',
        'spaces' => 'spaces',
        'contact' => 'contact',
    ],

    // Contact form "reason" values; labels in lang/*/contact.php (contact.reasons.*)
    'enquiry_reasons' => ['general', 'room', 'lagoon', 'events'],

    // The official site publishes a single contact for everything.
    // The name is a key in lang/*/contact.php (contact.departments.*).
    'departments' => [
        ['key' => 'reservations', 'email' => 'reservas@hotelreina.co.mz', 'phone' => '+258 87 450 4466'],
    ],

    // Spaces & events page (and the home page carousel), in this order.
    // key => image + contact-form reason for its button (null = no button).
    // Texts in lang/*/spaces.php (spaces.items.<key>).
    'spaces' => [
        'lagoon' => ['image' => 'images/spaces/lagoon.jpg', 'reason' => 'lagoon'],
        'garden' => ['image' => 'images/spaces/garden.jpg', 'reason' => 'events'],
        'halls' => ['image' => 'images/spaces/halls.jpg', 'reason' => 'events'],
        'pool' => ['image' => 'images/spaces/pool.jpg', 'reason' => null],
    ],

];
