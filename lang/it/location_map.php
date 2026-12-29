<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Mappa Posizioni',
        'group' => 'Geo',
    ],
    'label' => 'Location Map',
    'plural_label' => 'Location Map (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea location map',
        ],
        'edit' => [
            'label' => 'Modifica location map',
        ],
        'delete' => [
            'label' => 'Elimina location map',
        ],
    ],
];
