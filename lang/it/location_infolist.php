<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'lat' => [
            'label' => 'Latitudine',
        ],
        'lng' => [
            'label' => 'Longitudine',
        ],
        'street' => [
            'label' => 'Via',
        ],
        'city' => [
            'label' => 'Città',
        ],
        'state' => [
            'label' => 'Stato o regione',
        ],
        'zip' => [
            'label' => 'CAP',
        ],
        'formatted_address' => [
            'label' => 'Indirizzo completo',
        ],
        'processed' => [
            'label' => 'Coordinate elaborate',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
    ],
    'sections' => [
        'main' => [
            'heading' => 'Dati della località',
        ],
        'position' => [
            'heading' => 'Posizione',
        ],
        'address' => [
            'heading' => 'Indirizzo',
        ],
    ],
];
