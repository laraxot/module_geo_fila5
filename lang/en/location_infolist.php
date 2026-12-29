<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'lat' => [
            'label' => 'Latitude',
        ],
        'lng' => [
            'label' => 'Longitude',
        ],
        'street' => [
            'label' => 'Street',
        ],
        'city' => [
            'label' => 'City',
        ],
        'state' => [
            'label' => 'State or region',
        ],
        'zip' => [
            'label' => 'Postcode',
        ],
        'formatted_address' => [
            'label' => 'Full address',
        ],
        'processed' => [
            'label' => 'Coordinates processed',
        ],
        'description' => [
            'label' => 'Description',
        ],
    ],
    'sections' => [
        'main' => [
            'heading' => 'Location details',
        ],
        'position' => [
            'heading' => 'Position',
        ],
        'address' => [
            'heading' => 'Address',
        ],
    ],
];
