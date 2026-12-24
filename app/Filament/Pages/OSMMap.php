<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Pages;

use Modules\Geo\Filament\Widgets\GeoMapWidget;
use Modules\Xot\Filament\Pages\XotBasePage;

class OSMMap extends XotBasePage
{
    /** @var view-string */
    protected string $view = 'xot::filament.pages.simple';

    /**
     * Pagina di prova/sviluppo: solo in ambiente locale. In produzione non compare nel menu e l'indirizzo
     * risponde 403 (audit di rilascio 17/11/2026: la pagina andava in errore 500 o, per EnvPage, permetteva
     * di toccare il file .env dal pannello).
     */
    public static function canAccess(): bool
    {
        return app()->isLocal() && parent::canAccess();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return app()->isLocal() && parent::shouldRegisterNavigation();
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    /**
     * Mappa OpenStreetMap: lo stesso widget della dashboard Geo (Leaflet, livelli strada/satellite,
     * cluster, mappa di calore). I vecchi widget (OSMMapWidget, webbingbrasil) non sono compatibili con Filament 5.
     */
    protected function getHeaderWidgets(): array
    {
        return [
            GeoMapWidget::class,
        ];
    }
}
