<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Here;

use Illuminate\Support\Facades\Http;
use Modules\Tenant\Actions\Config\GetTenantConfigValueAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Durata e lunghezza percorso via HERE Routing API v8.
 *
 * Sostituiva `HereService::getDurationAndLength()`, cancellata il 2026-12-03 (#247).
 *
 * Nota sul ramo «nessuna rotta» qui sotto: `HereService` in quel punto aveva un `dddx($json)`
 * vivo, che scarica la variabile e **termina la richiesta**, rendendo irraggiungibile il
 * `return null` che la seguiva. Ci si entra ogni volta che HERE risponde senza `routes` — chiave
 * non valida, quota esaurita, nessun percorso fra i due punti — quindi un errore del servizio
 * esterno faceva morire la pagina (#9). Qui `return null` e basta, che e' il comportamento
 * giusto: chi chiama sa gia' trattare il `null`.
 */
final class GetHereRouteSummaryAction
{
    use QueueableAction;

    /**
     * @return array<string, mixed>|null
     */
    public function execute(float $lat1, float $lon1, float $lat2, float $lon2): ?array
    {
        $apiKey = app(GetTenantConfigValueAction::class)->execute('geo.config.api_keys.here');
        if (! is_string($apiKey) || trim($apiKey) === '') {
            return null;
        }

        $data = [
            'transportMode' => 'car',
            'origin' => $lat1.','.$lon1,
            'destination' => $lat2.','.$lon2,
            'return' => 'summary',
            'apiKey' => $apiKey,
        ];

        $response = Http::get('https://router.hereapi.com/v8/routes', $data);
        if (! method_exists($response, 'json')) {
            throw new \Exception('['.__LINE__.']['.__FILE__.']');
        }

        $json = $response->json();
        if (! is_array($json)) {
            throw new \Exception('['.__LINE__.']['.__FILE__.']');
        }

        if (! isset($json['routes']) || ! is_array($json['routes'])) {
            return null;
        }

        if (! isset($json['routes'][0]) || ! is_array($json['routes'][0])) {
            return null;
        }

        $sections = $json['routes'][0]['sections'] ?? null;
        if (! is_array($sections) || ! isset($sections[0]) || ! is_array($sections[0])) {
            return null;
        }

        $summary = $sections[0]['summary'] ?? null;
        if (! is_array($summary)) {
            return null;
        }

        $res = [];
        foreach ($summary as $key => $value) {
            if (is_string($key)) {
                $res[$key] = $value;
            }
        }

        return $res;
    }
}
