<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Geo Settings',
        'plural' => 'Geo Settings',
        'group' => [
            'name' => 'Configuration',
            'description' => 'Geographic module configuration',
        ],
        'label' => 'Settings',
        'sort' => '34',
        'icon' => 'ui-settings',
    ],
    'fields' => [
        'nominatim_per_client_per_minute' => [
            'label' => 'Address lookups per minute per visitor',
            'helper_text' => 'How many uncached address lookups a visitor can make in one minute. OpenStreetMap accepts one per second for the whole site.',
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
            'units' => 'Measurement Units',
            'language' => 'Map Language',
            'theme' => 'Tema Mappe',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'enabled' => [
            'label' => 'Lookup from a full address',
            'helper_text' => 'Finds the coordinates of an address with the map providers. The OpenStreetMap search has its own switch in the server configuration.',
            'disabled_error' => 'Address lookup is turned off in the settings.',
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
    'label' => 'setting',
    'plural_label' => 'Settings',
    'title' => 'Settings',
];
