<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Navigation Label',
        'group' => 'Geo',
        'icon' => 'heroicon-o-document-text',
    ],
    'label' => 'Location Map Table',
    'plural_label' => 'Location Map Table (Plurale)',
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
            'label' => 'Crea location map table',
        ],
        'edit' => [
            'label' => 'Modifica location map table',
        ],
        'delete' => [
            'label' => 'Elimina location map table',
        ],
    ],
];
