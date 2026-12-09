<?php

/*
|--------------------------------------------------------------------------
| Site languages
|--------------------------------------------------------------------------
| Every public URL is prefixed with one of these keys (/pt/rooms, /en/rooms…).
| The first entry is the default; it is also used when a visitor's browser
| language is not supported. Add a language by adding an entry here, a
| lang/<key>/ folder, and the translations for the database content.
|
| flag     → file in public/images/flags/<flag>.svg
| hreflang → value for <link rel="alternate" hreflang="…">
| og       → value for <meta property="og:locale">
*/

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
