<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'lat' => [
            'label' => 'Breitengrad',
        ],
        'lng' => [
            'label' => 'Längengrad',
        ],
        'street' => [
            'label' => 'Straße',
        ],
        'city' => [
            'label' => 'Stadt',
        ],
        'state' => [
            'label' => 'Staat oder Region',
        ],
        'zip' => [
            'label' => 'PLZ',
        ],
        'formatted_address' => [
            'label' => 'Vollständige Adresse',
        ],
        'processed' => [
            'label' => 'Koordinaten verarbeitet',
        ],
        'description' => [
            'label' => 'Beschreibung',
        ],
    ],
    'sections' => [
        'main' => [
            'heading' => 'Standortdaten',
        ],
        'position' => [
            'heading' => 'Position',
        ],
        'address' => [
            'heading' => 'Adresse',
        ],
    ],
];
