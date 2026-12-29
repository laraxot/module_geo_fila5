<?php

declare(strict_types=1);

return [
    'field' => [
        'label' => 'Indirizzi',
        'help' => [
            'title' => 'Gestione indirizzi',
            'description' => 'Puoi aggiungere più indirizzi. Con più indirizzi potrai specificare un nome identificativo e designare uno come principale.',
            'primary_note' => 'Solo un indirizzo può essere impostato come principale alla volta.',
        ],
        'actions' => [
            'add' => 'Aggiungi indirizzo',
            'remove' => 'Rimuovi indirizzo',
            'move_up' => 'Sposta Su',
            'move_down' => 'Sposta Giù',
        ],
        'empty_state' => [
            'title' => 'Nessun indirizzo configurato',
            'description' => 'Inizia aggiungendo il primo indirizzo.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome indirizzo',
            'placeholder' => 'es. Sede Principale, Filiale Nord, Casa',
            'help' => 'Nome identificativo per questo indirizzo (visibile solo con più indirizzi]',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'is_primary' => [
            'label' => 'Indirizzo principale',
            'help' => 'Designa questo come indirizzo principale (solo uno può essere principale]',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'route' => [
            'label' => 'Via',
        ],
        'locality' => [
            'label' => 'Comune',
        ],
        'administrative_area_level_3' => [
            'label' => 'Frazione / area',
        ],
        'administrative_area_level_2' => [
            'label' => 'Provincia',
        ],
        'postal_code' => [
            'label' => 'CAP',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
    ],
    'messages' => [
        'validation' => [
            'min_items' => 'È richiesto almeno :min indirizzo/i.',
            'max_items' => 'Non è possibile avere più di :max indirizzi.',
            'primary_required' => 'Almeno un indirizzo deve essere designato come principale.',
        ],
        'success' => [
            'added' => 'Indirizzo aggiunto con successo.',
            'updated' => 'Indirizzi aggiornati con successo.',
            'removed' => 'Indirizzo rimosso con successo.',
            'primary_set' => 'Indirizzo principale aggiornato.',
        ],
    ],
    'tooltips' => [
        'name_visibility' => 'Il campo nome è visibile solo quando hai più di un indirizzo',
        'primary_exclusivity' => 'Impostando questo come principale, tutti gli altri diventeranno secondari',
        'single_primary' => 'Con un solo indirizzo, questo è automaticamente il principale',
    ],
    'label' => 'Indirizzi',
    'plural_label' => 'Indirizzi',
    'navigation' => [
        'name' => 'Indirizzi',
        'plural' => 'Indirizzi',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Indirizzi',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea indirizzi',
        ],
        'edit' => [
            'label' => 'Modifica indirizzi',
        ],
        'delete' => [
            'label' => 'Elimina indirizzi',
        ],
        'layout' => [
            'label' => 'Vista',
        ],
        'view' => [
            'label' => 'Vedi',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun indirizzo',
        'empty_description' => 'Non ci sono indirizzi da mostrare: crea il primo indirizzo o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'type' => [
            'label' => 'Tipo',
        ],
        'is_primary' => [
            'label' => 'Principale',
        ],
    ],
];
