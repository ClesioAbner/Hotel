<?php

// Solo las reglas que usan los formularios del sitio; el resto recurre a lang/en.
return [
    'email' => 'El campo :attribute debe ser una dirección de correo válida.',
    'in' => 'El valor seleccionado en :attribute no es válido.',
    'max' => [
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'prohibited' => 'El campo :attribute no está permitido.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',

    'attributes' => [
        'name' => 'nombre',
        'first_name' => 'nombre',
        'last_name' => 'apellidos',
        'email' => 'correo electrónico',
        'phone' => 'teléfono',
        'reason' => 'motivo de la consulta',
        'message' => 'consulta',
    ],
];
