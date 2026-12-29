<?php

declare(strict_types=1);

return [
    'tab' => [
        'index' => 'Lista',
        'create' => 'Aggiungi luogo',
        'edit' => 'Modifica luogo',
    ],
    'label' => 'Places',
    'plural_label' => 'Places (Plurale)',
    'navigation' => [
        'name' => 'Places',
        'plural' => 'Places',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Places',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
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
            'label' => 'Crea places',
        ],
        'edit' => [
            'label' => 'Modifica places',
        ],
        'delete' => [
            'label' => 'Elimina places',
        ],
    ],
];
