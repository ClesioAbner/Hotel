<?php

// Páginas de erro, pelo número do erro.
return [
    'home' => 'Voltar ao início',

    '403' => [
        'title' => 'Sem acesso',
        'text' => 'Não tem autorização para abrir esta página.',
    ],

    '404' => [
        'title' => 'Página não encontrada',
        'text' => 'O endereço pode estar errado ou a página já não existir.',
    ],

    '419' => [
        'title' => 'A página expirou',
        'text' => 'Esteve aberta demasiado tempo. Volte atrás, atualize a página e envie de novo.',
    ],

    '429' => [
        'title' => 'Demasiados pedidos',
        'text' => 'Espere um minuto e tente de novo. Se for urgente, ligue-nos.',
    ],

    '500' => [
        'title' => 'Algo correu mal',
        'text' => 'Estamos a ter um problema. Tente de novo daqui a pouco ou ligue-nos.',
    ],

    '503' => [
        'title' => 'Voltamos já',
        'text' => 'O site está em manutenção. Tente de novo daqui a pouco ou ligue-nos.',
    ],
];
