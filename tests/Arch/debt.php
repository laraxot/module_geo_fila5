<?php

declare(strict_types=1);

/*
 * Debito di architettura di Modules\Geo: classi che oggi violano una regola di Modules/Xot/tests/Arch/ArchitectureTest.php.
 * Misurato il 2026-11-18. Solo in discesa: chi corregge una classe la toglie, chi aggiunge una voce lo spiega nella PR.
 * Ogni voce deve stare nel namespace di questo pacchetto (lo verifica ArchitectureTest).
 *
 * ADR: Modules/Xot/docs/adr/0020-architecture-tests-pest-arch.md
 */

return [
    // md5/sha1/uniqid/rand/extract nel codice di produzione: quasi sempre usi non crittografici (chiavi di cache, id), da rivedere uno per uno; factory e seeder sono esclusi a parte
    'security' => [
        'Modules\Geo\Actions\Address\FormatAddressAction',
        'Modules\Geo\Actions\GoogleMapsAction',
        'Modules\Geo\Actions\GoogleMaps\GoogleMapsHttpAction',
        'Modules\Geo\Actions\Osm\QueryNominatimAction',
        'Modules\Geo\Adapters\GeoHttpClientBase',
        'Modules\Geo\Models\ComuneJson',
        'Modules\Geo\Models\GeoJsonModel',
        'Modules\Geo\Models\Traits\SushiToJsons',
        'Modules\Geo\Services\BaseGeoService',
        'Modules\Geo\Services\GoogleMapsService',
        'Modules\Geo\View\Components\PointMap',
    ],
    // classi in un namespace Services (regola No Services, DCP-270); NoServicesTest le vede come cartelle
    //
    // Le otto classi hanno gia' un'Action successore (il docblock dell'Action dice quale metodo sostituisce,
    // base_quaeris_fila5#247) e nessun chiamante di produzione, ma sono ancora sul disco insieme a
    // tests/Unit/Services: la lista descrive il disco di oggi. Quando le cartelle verranno cancellate la chiave
    // diventa [] e le due voci Services di 'security' spariscono.
    // 2026-12-03: da otto a quattro. Cancellate HereService, BaseGeoService, GeoDataService e
    // GeoDataValidator, ciascuna dopo aver verificato per conto proprio che il successore
    // copra **tutti** i suoi metodi pubblici e che non avesse chiamanti — non in blocco, perche'
    // l'affermazione che stava qui («le otto hanno gia' un'Action successore e nessun
    // chiamante») e' vera sui successori ma non basta a decidere: GeoDataValidator era usata da
    // GeoDataService, quindi andava cancellata dopo, e GeoService ha una Facade
    // (app/Facades/GeoServiceFacade.php) e un binding nel proprio provider, quindi cancellarla
    // con le altre romperebbe qualcosa.
    //
    // Cio' che e' stato verificato, una per una:
    // - HereService: un metodo, zero riferimenti, successore GetHereRouteSummaryAction.
    // - BaseGeoService: `abstract`, soli membri protected, e **nessuna sottoclasse** — codice
    //   irraggiungibile, non istanziabile e senza eredi. Successore GoogleMapsHttpAction.
    // - GeoDataService: cinque metodi, tutti e cinque coperti da LoadGeoHierarchyAction
    //   (getRegions/getProvinces/getCities/getCap/clearCache -> executeRegions/...).
    // - GeoDataValidator: tre metodi; `checkIntegrity()` e' `ValidateGeoDataIntegrityAction::execute()`
    //   con lo stesso corpo, `getErrors()` ha lo stesso nome, `validate()` e' diventato privato
    //   dentro l'Action e non aveva chiamanti esterni.
    //
    // Le quattro che restano hanno 9, 3, 4 e 4 metodi pubblici contro 2, 2, 1 e 3 Action che
    // dichiarano di sostituirle: nessuna e' coperta per intero, ed e' il lavoro di #247.
    'services' => [
        'Modules\Geo\Services\GeoService',
        'Modules\Geo\Services\GeocodingService',
        'Modules\Geo\Services\GoogleMapsService',
        'Modules\Geo\Services\MapService',
    ],
];
