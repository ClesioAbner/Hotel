<?php

// Todos os endereços públicos começam por uma destas chaves (/pt/rooms, /en/rooms…).
// A primeira é o idioma por omissão, usado quando o do navegador não existe no site.
// Para acrescentar um idioma: juntá-lo aqui, criar lang/<chave>/ e traduzir database/data/rooms.php.
//
// flag: bandeira em public/images/flags/<flag>.svg
// hreflang: idioma da página para os motores de busca
// og: idioma da página para as redes sociais

return [
    'locales' => [
        'pt' => ['name' => 'Português', 'flag' => 'mz', 'hreflang' => 'pt-MZ', 'og' => 'pt_MZ'],
        'en' => ['name' => 'English', 'flag' => 'gb', 'hreflang' => 'en-GB', 'og' => 'en_GB'],
        'es' => ['name' => 'Español', 'flag' => 'es', 'hreflang' => 'es-ES', 'og' => 'es_ES'],
        'fr' => ['name' => 'Français', 'flag' => 'fr', 'hreflang' => 'fr-FR', 'og' => 'fr_FR'],
    ],

    // Cookie que guarda o último idioma escolhido, durante um ano.
    // O nome também está em bootstrap/app.php.
    'cookie' => 'locale',
    'cookie_minutes' => 60 * 24 * 365,
];
