<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Feature;

use Illuminate\Support\Facades\Log;
use Modules\Geo\Actions\Geolocation\RecordGeolocationReportAction;
use Modules\Geo\Tests\TestCase;

uses(TestCase::class);

/*
 * Esito anonimo delle richieste di posizione (docs/contracts/record-geolocation-report-action.md, Geo ADR 0006):
 * nel log solo esito, codice, precisione arrotondata, durata, permesso e user agent; mai coordinate ne' IP.
 */

it('scrive nel log l\'esito con la precisione arrotondata e lo user agent, senza coordinate', function (): void {
    $log = Log::spy();

    $this->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14; SM-S911B) Chrome/131 Mobile Safari/537.36')
        ->postJson('/api/geo/location-reports', [
            'outcome' => 'approximate', 'accuracy' => 3456.7, 'stage' => 'fast', 'permission' => 'granted',
            'duration_ms' => 812, 'in_app' => false, 'native' => false, 'explicit' => true,
            'latitude' => 41.117, 'longitude' => 16.871,
        ])
        ->assertNoContent();

    $log->shouldHaveReceived('info')->once()->withArgs(function (string $message, array $context): bool {
        return $message === 'geo.location_report'
            && $context['outcome'] === 'approximate'
            && $context['accuracy_m'] === 3500
            && $context['error_code'] === null
            && is_string($context['user_agent']) && str_contains($context['user_agent'], 'SM-S911B')
            && ! array_key_exists('latitude', $context)
            && ! array_key_exists('ip', $context);
    });
})->group('GEO-REPORT-INV-1');

it('ignora un esito sconosciuto e scarta i valori fuori elenco', function (): void {
    $record = app(RecordGeolocationReportAction::class);

    expect($record->execute(['outcome' => 'boh'], 'UA'))->toBeNull();

    $saved = $record->execute([
        'outcome' => 'error', 'error_code' => 9, 'stage' => '<script>', 'permission' => 'maybe',
        'duration_ms' => -5, 'in_app' => 'yes', 'accuracy' => 'x',
    ], str_repeat('a', 500));

    expect($saved)->toMatchArray([
        'outcome' => 'error', 'error_code' => null, 'stage' => null, 'permission' => null,
        'duration_ms' => null, 'in_app' => false, 'accuracy_m' => null, 'user_agent' => str_repeat('a', 300),
    ]);
})->group('GEO-REPORT-INV-2');

it('tiene il codice d\'errore solo per gli errori e le precisioni piccole come sono', function (): void {
    $record = app(RecordGeolocationReportAction::class);

    expect($record->execute(['outcome' => 'error', 'error_code' => 3], null))->toMatchArray(['error_code' => 3])
        ->and($record->execute(['outcome' => 'precise', 'error_code' => 3, 'accuracy' => 8.4], null))
        ->toMatchArray(['error_code' => null, 'accuracy_m' => 8]);
})->group('GEO-REPORT-INV-3');
