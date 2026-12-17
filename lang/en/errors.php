<?php

// Páginas de erro, pelo número do erro.
return [
    'home' => 'Back to home',

    '403' => [
        'title' => 'No access',
        'text' => 'You are not allowed to open this page.',
    ],

    '404' => [
        'title' => 'Page not found',
        'text' => 'The address may be wrong or the page may no longer exist.',
    ],

    '419' => [
        'title' => 'This page has expired',
        'text' => 'It was open for too long. Go back, refresh the page and send it again.',
    ],

    '429' => [
        'title' => 'Too many requests',
        'text' => 'Wait a minute and try again. If it is urgent, call us.',
    ],

    '500' => [
        'title' => 'Something went wrong',
        'text' => 'We are having a problem. Try again shortly or call us.',
    ],

    '503' => [
        'title' => 'We will be right back',
        'text' => 'The website is under maintenance. Try again shortly or call us.',
    ],
];
