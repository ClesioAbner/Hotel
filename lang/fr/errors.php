<?php

// Páginas de erro, pelo número do erro.
return [
    'home' => 'Retour à l’accueil',

    '403' => [
        'title' => 'Accès refusé',
        'text' => 'Vous n’êtes pas autorisé à ouvrir cette page.',
    ],

    '404' => [
        'title' => 'Page introuvable',
        'text' => 'L’adresse est peut-être incorrecte ou la page n’existe plus.',
    ],

    '419' => [
        'title' => 'La page a expiré',
        'text' =>
            'Elle est restée ouverte trop longtemps. Revenez en arrière, actualisez la page et renvoyez le formulaire.',
    ],

    '429' => [
        'title' => 'Trop de demandes',
        'text' => 'Attendez une minute et réessayez. Si c’est urgent, appelez-nous.',
    ],

    '500' => [
        'title' => 'Un problème est survenu',
        'text' => 'Nous rencontrons un problème. Réessayez dans un instant ou appelez-nous.',
    ],

    '503' => [
        'title' => 'Nous revenons tout de suite',
        'text' => 'Le site est en maintenance. Réessayez dans un instant ou appelez-nous.',
    ],
];
