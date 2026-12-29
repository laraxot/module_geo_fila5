<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Geo-Einstellungen',
        'plural' => 'Geo-Einstellungen',
        'group' => [
            'name' => 'Konfiguration',
            'description' => 'Konfiguration des geografischen Moduls',
        ],
        'label' => 'Einstellungen',
        'sort' => 34,
        'icon' => 'ui-settings',
    ],
    'fields' => [
        'nominatim_per_client_per_minute' => [
            'label' => 'Adresssuchen pro Minute und Besucher',
            'helper_text' => 'Wie viele noch nicht zwischengespeicherte Adresssuchen ein Besucher pro Minute ausführen darf. Der OpenStreetMap-Dienst erlaubt eine pro Sekunde für die gesamte Website.',
        ],
        'default_map_provider' => [
            'label' => 'Standard-Kartenanbieter',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'api_keys' => [
            'google_maps' => 'API-Schlüssel Google Maps',
            'mapbox' => 'API-Schlüssel Mapbox',
            'here' => 'API-Schlüssel HERE Maps',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'default_location' => [
            'lat' => 'Standard-Breitengrad',
            'lng' => 'Standard-Längengrad',
            'zoom' => 'Standard-Zoom',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'display_options' => [
            'units' => 'Maßeinheiten',
            'language' => 'Kartensprache',
            'theme' => 'Karten-Theme',
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'enabled' => [
            'label' => 'Suche nach vollständiger Adresse',
            'helper_text' => 'Sucht die Koordinaten einer Adresse bei den Kartenanbietern. Die OpenStreetMap-Suche hat einen eigenen Schalter in der Serverkonfiguration.',
            'disabled_error' => 'Die Adresssuche ist in den Einstellungen ausgeschaltet.',
        ],
    ],
    'providers' => [
        'google' => 'Google Maps',
        'mapbox' => 'Mapbox',
        'here' => 'HERE Maps',
        'osm' => 'OpenStreetMap',
    ],
    'units' => [
        'metric' => 'Metrisch',
        'imperial' => 'Imperial',
    ],
    'label' => 'Einstellung',
    'plural_label' => 'Einstellung (Plural)',
    'actions' => [
        'create' => [
            'label' => 'Einstellung erstellen',
        ],
        'edit' => [
            'label' => 'Einstellung bearbeiten',
        ],
        'delete' => [
            'label' => 'Einstellung löschen',
        ],
        'save' => [
            'label' => 'Speichern',
        ],
    ],
    'title' => 'Einstellungen',
];
