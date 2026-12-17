<?php

// Apenas as regras usadas pelos formulários do site; o resto cai para lang/en.
return [
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'enum' => 'La valeur sélectionnée pour :attribute n’est pas valide.',
    'max' => [
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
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
