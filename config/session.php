<?php

// Só o que difere do Laravel. As restantes opções vêm do framework e do ficheiro .env.
return [
    // Guarda a sessão em JSON, que não permite reconstruir objetos PHP, e cifrada.
    'serialization' => 'json',
    'encrypt' => true,

    // No servidor, o navegador só envia os cookies por HTTPS.
    'secure' => env('SESSION_SECURE_COOKIE', env('APP_ENV') === 'production'),
];
