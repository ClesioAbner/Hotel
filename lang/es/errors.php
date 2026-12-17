<?php

// Páginas de erro, pelo número do erro.
return [
    'home' => 'Volver al inicio',

    '403' => [
        'title' => 'Sin acceso',
        'text' => 'No tiene autorización para abrir esta página.',
    ],

    '404' => [
        'title' => 'Página no encontrada',
        'text' => 'Puede que la dirección sea incorrecta o que la página ya no exista.',
    ],

    '419' => [
        'title' => 'La página ha caducado',
        'text' => 'Ha estado abierta demasiado tiempo. Vuelva atrás, actualice la página y envíe de nuevo.',
    ],

    '429' => [
        'title' => 'Demasiadas solicitudes',
        'text' => 'Espere un minuto e inténtelo de nuevo. Si es urgente, llámenos.',
    ],

    '500' => [
        'title' => 'Algo ha salido mal',
        'text' => 'Tenemos un problema. Inténtelo de nuevo dentro de poco o llámenos.',
    ],

    '503' => [
        'title' => 'Volvemos enseguida',
        'text' => 'El sitio está en mantenimiento. Inténtelo de nuevo dentro de poco o llámenos.',
    ],
];
