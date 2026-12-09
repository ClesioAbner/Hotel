<?php

// Every public URL starts with one of these keys (/pt/rooms, /en/rooms…).
// The first one is the default, also used when the browser language is not supported.
// To add a language: add it here, create lang/<key>/ and translate database/data/rooms.php.
//
// flag: file in public/images/flags/<flag>.svg
// hreflang: value of <link rel="alternate" hreflang="…">
// og: value of <meta property="og:locale">

return [

    'locales' => [
        'pt' => ['name' => 'Português', 'flag' => 'mz', 'hreflang' => 'pt-MZ', 'og' => 'pt_MZ'],
        'en' => ['name' => 'English', 'flag' => 'gb', 'hreflang' => 'en-GB', 'og' => 'en_GB'],
        'es' => ['name' => 'Español', 'flag' => 'es', 'hreflang' => 'es-ES', 'og' => 'es_ES'],
        'fr' => ['name' => 'Français', 'flag' => 'fr', 'hreflang' => 'fr-FR', 'og' => 'fr_FR'],
    ],

    // Cookie that remembers the visitor's last chosen language (1 year).
    'cookie' => 'locale',
    'cookie_minutes' => 60 * 24 * 365,

];
