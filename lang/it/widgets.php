<?php

declare(strict_types=1);

return [
    'location' => [
        'title' => 'Selezione Località',
        'submit' => 'Seleziona',
        'messages' => [
            'success' => 'Località selezionata con successo',
            'error' => 'Errore durante la selezione della località',
        ],
    ],
    'label' => 'Widgets',
    'plural_label' => 'Widgets (Plurale)',
    'navigation' => [
        'name' => 'Widgets',
        'plural' => 'Widgets',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Widgets',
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
            'label' => 'Crea widgets',
        ],
        'edit' => [
            'label' => 'Modifica widgets',
        ],
        'delete' => [
            'label' => 'Elimina widgets',
        ],
    ],
    'base_map' => [
        'aria_label' => 'Mappa interattiva',
        'fullscreen' => 'Schermo intero',
        'fullscreen_exit' => 'Esci da schermo intero',
        'locate' => 'Centra sulla mia posizione',
        'layer_satellite' => 'Satellite',
        'markers_shown' => 'Mostrati :count marker',
    ],
];
