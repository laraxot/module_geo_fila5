<?php

declare(strict_types=1);

namespace Modules\Geo\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction;

/**
 * POST /api/geo/location-reports — esito anonimo di una richiesta di posizione (RecordGeolocationReportAction).
 * Lo manda `navigator.sendBeacon` dal selettore del punto: gruppo `api`, senza sessione ne' CSRF, risposta vuota.
 *
 * @see ../../../docs/contracts/record-geolocation-report-action.md
 */
final class GeolocationReportController
{
    public function __invoke(Request $request, RecordGeolocationReportAction $record): Response
    {
        /** @var array<array-key, mixed> $input */
        $input = $request->json()->all();
        $record->execute($input, $request->userAgent());

        return new Response('', 204);
    }
}
