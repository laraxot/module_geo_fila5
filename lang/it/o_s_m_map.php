<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Mappa OSM',
        'group' => 'Geo',
    ],
    'label' => 'Mappa OSM',
    'plural_label' => 'Mappe OSM',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuova mappa',
        ],
        'edit' => [
            'label' => 'Modifica mappa',
        ],
        'delete' => [
            'label' => 'Elimina mappa',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'title' => 'Mappa OpenStreetMap',
];
