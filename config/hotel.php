<?php

use App\Enums\EnquiryReason;

// Factos do hotel e estrutura das páginas (contactos, imagens, ordem).
// Os textos estão em lang/{pt,en,es,fr}/ e os quartos em database/data/rooms.php.
// Fontes: https://hotelreina.co.mz e a ficha do hotel em welela.co.mz.
// Acrescentar aqui apenas factos que o hotel já tenha publicado.

$email = 'reservas@hotelreina.co.mz';
$phone = '+258 87 450 4466';

return [
    'name' => 'HOTEL REINA',
    'short_name' => 'Hotel Reina',
    'stars' => 3,
    'experience_years' => 11, // "11 Anos de Experiência", em hotelreina.co.mz
    'currency' => 'MT',

    'email' => $email,
    'phone' => $phone,
    'city' => 'Kumbeza, Marracuene, Moçambique',
    'address' => ['Av. de Moçambique n.º 1718, Kumbeza', 'Marracuene, Moçambique'],
    'map_url' =>
        'https://www.google.com/maps/search/?api=1&query=Hotel+Reina+Av.+de+Mo%C3%A7ambique+1718+Kumbeza+Marracuene',

    'socials' => [
        'Instagram' => 'https://www.instagram.com/hotel_reina/',
        'Facebook' => 'https://www.facebook.com/hotelreinamaputo',
        'WhatsApp' => 'https://wa.me/258874504466',
    ],

    // Menu principal: nome da rota => chave do texto em lang/*/site.php (nav.*).
    'navigation' => [
        'home' => 'home',
        'about' => 'about',
        'rooms.index' => 'rooms',
        'spaces' => 'spaces',
        'contact' => 'contact',
    ],

    // O site oficial publica um único contacto para tudo.
    // key: chave do nome em lang/*/contact.php (departments.*).
    'departments' => [['key' => 'reservations', 'email' => $email, 'phone' => $phone]],

    // Espaços, pela ordem em que aparecem na página própria e no carrossel do início.
    // Os textos estão em lang/*/spaces.php (items.<chave>).
    // reason: motivo já escolhido no formulário de contacto (null = sem botão).
    'spaces' => [
        'lagoon' => ['image' => 'images/spaces/lagoon.jpg', 'reason' => EnquiryReason::Lagoon],
        'garden' => ['image' => 'images/spaces/garden.jpg', 'reason' => EnquiryReason::Events],
        'halls' => ['image' => 'images/spaces/halls.jpg', 'reason' => EnquiryReason::Events],
        'pool' => ['image' => 'images/spaces/pool.jpg', 'reason' => null],
    ],
];
