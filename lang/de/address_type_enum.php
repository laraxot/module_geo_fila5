<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `geo::address_type_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'home' => [
            'label' => 'Privat',
            'color' => 'primary',
            'icon' => 'heroicon-o-home',
        ],
        'work' => [
            'label' => 'Arbeit',
            'color' => 'info',
            'icon' => 'heroicon-o-briefcase',
        ],
        'billing' => [
            'label' => 'Rechnung',
            'color' => 'warning',
            'icon' => 'heroicon-o-credit-card',
        ],
        'shipping' => [
            'label' => 'Lieferung',
            'color' => 'success',
            'icon' => 'heroicon-o-truck',
        ],
        'legal' => [
            'label' => 'Firmensitz',
            'color' => 'gray',
            'icon' => 'heroicon-o-building-office',
        ],
        'other' => [
            'label' => 'Sonstige',
            'color' => 'gray',
            'icon' => 'heroicon-o-map-pin',
        ],
    ],
];
