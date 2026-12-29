<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `geo::address_type_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'home' => [
            'label' => 'Home',
            'color' => 'primary',
            'icon' => 'heroicon-o-home',
        ],
        'work' => [
            'label' => 'Work',
            'color' => 'info',
            'icon' => 'heroicon-o-briefcase',
        ],
        'billing' => [
            'label' => 'Billing',
            'color' => 'warning',
            'icon' => 'heroicon-o-credit-card',
        ],
        'shipping' => [
            'label' => 'Shipping',
            'color' => 'success',
            'icon' => 'heroicon-o-truck',
        ],
        'legal' => [
            'label' => 'Registered office',
            'color' => 'gray',
            'icon' => 'heroicon-o-building-office',
        ],
        'other' => [
            'label' => 'Other',
            'color' => 'gray',
            'icon' => 'heroicon-o-map-pin',
        ],
    ],
];
