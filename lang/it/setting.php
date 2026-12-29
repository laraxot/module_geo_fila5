<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Impostazioni geo',
        'plural' => 'Impostazioni geo',
        'group' => [
            'name' => 'Configurazione',
            'description' => 'Configurazione del modulo geografico',
        ],
        'label' => 'Impostazioni',
        'sort' => 34,
        'icon' => 'ui-settings',
    ],
    'fields' => [
        'nominatim_per_client_per_minute' => [
            'label' => 'Ricerche di indirizzi al minuto per visitatore',
            'helper_text' => 'Quante ricerche di indirizzi non già in memoria può fare un visitatore in un minuto. Il servizio OpenStreetMap ne accetta una al secondo per tutto il sito.',
        ],
        'default_map_provider' => [
            'label' => 'Provider Mappa Predefinito',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'api_keys' => [
            'google_maps' => 'API Key Google Maps',
            'mapbox' => 'API Key Mapbox',
            'here' => 'API Key HERE Maps',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'default_location' => [
            'lat' => 'Latitudine Predefinita',
            'lng' => 'Longitudine Predefinita',
            'zoom' => 'Zoom Predefinito',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'display_options' => [
            'units' => 'Unità di Misura',
            'language' => 'Lingua mappe',
            'theme' => 'Tema Mappe',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'enabled' => [
            'label' => 'Ricerca da indirizzo completo',
            'helper_text' => 'Cerca le coordinate di un indirizzo presso i fornitori di mappe. La ricerca OpenStreetMap ha un interruttore a parte, nella configurazione del server.',
            'disabled_error' => 'La ricerca degli indirizzi è spenta nelle impostazioni.',
        ],
    ],
    'providers' => [
        'google' => 'Google Maps',
        'mapbox' => 'Mapbox',
        'here' => 'HERE Maps',
        'osm' => 'OpenStreetMap',
    ],
    'units' => [
        'metric' => 'Metrico',
        'imperial' => 'Imperiale',
    ],
    'label' => 'impostazione',
    'plural_label' => 'Impostazioni',
    'actions' => [
        'create' => [
            'label' => 'Crea setting',
        ],
        'edit' => [
            'label' => 'Modifica setting',
        ],
        'delete' => [
            'label' => 'Elimina setting',
        ],
        'save' => [
            'label' => 'Salva',
        ],
    ],
    'title' => 'Impostazioni',
];
