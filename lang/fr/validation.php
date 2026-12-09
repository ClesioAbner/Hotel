<?php

// Uniquement les règles utilisées par les formulaires du site ; le reste retombe sur lang/en.
return [
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'in' => 'La valeur sélectionnée pour :attribute n’est pas valide.',
    'max' => [
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
    'prohibited' => 'Le champ :attribute n’est pas autorisé.',
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être du texte.',

    'attributes' => [
        'name' => 'nom',
        'first_name' => 'prénom',
        'last_name' => 'nom',
        'email' => 'e-mail',
        'phone' => 'téléphone',
        'reason' => 'objet de la demande',
        'message' => 'demande',
    ],
];
