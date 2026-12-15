<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'GPS coordinates',
        'group' => 'Territory Management',
        'icon' => 'heroicon-o-map-pin',
        'sort' => '30',
    ],
    'fields' => [
        'latitude' => [
            'label' => 'Latitude',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'longitude' => [
            'label' => 'Longitude',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'select_position' => 'Select Position',
        'update_coordinates' => 'Update coordinates',
    ],
    'messages' => [
        'coordinates_updated' => 'Coordinates updated successfully',
        'invalid_coordinates' => 'Invalid coordinates',
    ],
    'title' => 'Device location',
    'label' => 'Device location',
    'plural_label' => 'Device locations',
    'widget' => [
        'locating' => [
            'label' => 'Getting your location...',
        ],
        'heading' => [
            'title' => 'Your position',
        ],
        'latitude' => [
            'label' => 'Latitude',
        ],
        'longitude' => [
            'label' => 'Longitude',
        ],
        'errors' => [
            'insecure' => 'The device location can only be read over a secure connection (HTTPS). Open the panel with an https:// address to use this page.',
            'unsupported' => 'This browser cannot read the device location.',
            'denied' => 'Permission denied: allow location access in the browser settings and reload the page.',
            'unavailable' => 'Location unavailable: check that location services are turned on.',
            'timeout' => 'The device did not answer in time. Reload the page to try again.',
        ],
    ],
];
