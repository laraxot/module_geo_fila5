<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Mappa Webbingbrasil',
        'group' => 'Gestione territorio',
        'icon' => 'heroicon-o-map',
        'sort' => 60,
    ],
    'controls' => [
        'zoom' => [
            'in' => 'Aumenta zoom',
            'out' => 'Diminuisci zoom',
        ],
        'fullscreen' => 'Schermo intero',
        'layers' => 'Cambia layer',
    ],
    'markers' => [
        'add' => 'Aggiungi marker',
        'remove' => 'Rimuovi marker',
        'edit' => 'Modifica marker',
    ],
    'messages' => [
        'marker_added' => 'Marker aggiunto con successo',
        'marker_removed' => 'Marker rimosso con successo',
        'marker_updated' => 'Marker aggiornato con successo',
    ],
    'label' => 'Webbingbrasil Map',
    'plural_label' => 'Webbingbrasil Map (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Webbingbrasil map',
        ],
        'edit' => [
            'label' => 'Modifica Webbingbrasil map',
        ],
        'delete' => [
            'label' => 'Elimina Webbingbrasil map',
        ],
    ],
    'sections' => [
        'unavailable' => [
            'title' => 'Mappa temporaneamente non disponibile',
        ],
    ],
    'unavailable' => [
        'disabled_notice' => [
            'description' => 'Il widget mappa è stato temporaneamente disabilitato durante la migrazione a Filament v4.',
        ],
        'restore_notice' => [
            'description' => 'Sarà ripristinato non appena saranno disponibili pacchetti compatibili.',
        ],
    ],
];
