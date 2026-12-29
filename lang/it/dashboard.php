<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Dashboard Geo',
        'plural' => 'Dashboard Geo',
        'group' => [
            'name' => 'Geo',
            'description' => 'Panoramica delle informazioni geografiche',
        ],
        'label' => 'Dashboard',
        'sort' => 30,
        'icon' => 'ui-dashboard',
    ],
    'widgets' => [
        'total_locations' => 'Totale località',
        'total_places' => 'Totale luoghi',
        'recent_activity' => 'Attività Recente',
        'popular_places' => 'Luoghi Popolari',
    ],
    'charts' => [
        'locations_by_type' => 'Località per Tipo',
        'places_by_category' => 'Luoghi per Categoria',
        'activity_timeline' => 'Timeline Attività',
    ],
    'label' => 'Dashboard',
    'plural_label' => 'Dashboard (Plurale)',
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
            'label' => 'Crea dashboard',
        ],
        'edit' => [
            'label' => 'Modifica dashboard',
        ],
        'delete' => [
            'label' => 'Elimina dashboard',
        ],
    ],
];
