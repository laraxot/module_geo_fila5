<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Coordinate GPS',
        'group' => 'Gestione Territorio',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 30,
    ],
    'fields' => [
        'latitude' => [
            'label' => 'Latitudine',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'longitude' => [
            'label' => 'Longitudine',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'select_position' => 'Seleziona Posizione',
        'update_coordinates' => 'Aggiorna Coordinate',
        'logout' => [
            'label' => 'logout',
        ],
    ],
    'messages' => [
        'coordinates_updated' => 'Coordinate aggiornate con successo',
        'invalid_coordinates' => 'Coordinate non valide',
    ],
    'title' => 'Posizione del dispositivo',
    'label' => 'Posizione del dispositivo',
    'plural_label' => 'Posizioni del dispositivo',
    'widget' => [
        'locating' => [
            'label' => 'Recupero posizione...',
        ],
        'heading' => [
            'title' => 'La tua posizione',
        ],
        'latitude' => [
            'label' => 'Latitudine',
        ],
        'longitude' => [
            'label' => 'Longitudine',
        ],
        'errors' => [
            'insecure' => 'La posizione del dispositivo si può leggere solo da una connessione sicura (HTTPS). Apri il pannello con un indirizzo https:// per usare questa pagina.',
            'unsupported' => 'Questo browser non permette di leggere la posizione del dispositivo.',
            'denied' => 'Permesso negato: consenti l\'accesso alla posizione nelle impostazioni del browser e ricarica la pagina.',
            'unavailable' => 'Posizione non disponibile: controlla che la localizzazione del dispositivo sia attiva.',
            'timeout' => 'Il dispositivo non ha risposto in tempo. Ricarica la pagina per riprovare.',
        ],
    ],
];
