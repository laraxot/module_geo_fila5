<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `geo::address_type_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'home' => [
            'label' => 'Casa',
            'color' => 'primary',
            'icon' => 'heroicon-o-home',
        ],
        'work' => [
            'label' => 'Lavoro',
            'color' => 'info',
            'icon' => 'heroicon-o-briefcase',
        ],
        'billing' => [
            'label' => 'Fatturazione',
            'color' => 'warning',
            'icon' => 'heroicon-o-credit-card',
        ],
        'shipping' => [
            'label' => 'Spedizione',
            'color' => 'success',
            'icon' => 'heroicon-o-truck',
        ],
        'legal' => [
            'label' => 'Sede legale',
            'color' => 'gray',
            'icon' => 'heroicon-o-building-office',
        ],
        'other' => [
            'label' => 'Altro',
            'color' => 'gray',
            'icon' => 'heroicon-o-map-pin',
        ],
    ],
];
