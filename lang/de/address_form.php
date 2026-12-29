<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'route' => [
            'label' => 'Straße',
        ],
        'street_number' => [
            'label' => 'Hausnummer',
        ],
        'locality' => [
            'label' => 'Gemeinde',
        ],
        'administrative_area_level_2' => [
            'label' => 'Provinz',
        ],
        'administrative_area_level_1' => [
            'label' => 'Region',
        ],
        'country' => [
            'label' => 'Land',
        ],
        'postal_code' => [
            'label' => 'PLZ',
        ],
        'is_primary' => [
            'label' => 'Hauptadresse',
        ],
    ],
    'sections' => [
        'main' => [
            'heading' => 'Hauptdaten',
        ],
        'address' => [
            'heading' => 'Adresse',
        ],
        'position' => [
            'heading' => 'Position',
        ],
    ],
];
