<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Adozione tabelle Geo create col prefisso legacy `liveuser_`.
 *
 * Causa (Ploi staging, 2026-12-29): le migrazioni Geo risultano eseguite
 * (batch 1, tabella `migrations`) ma le tabelle esistono solo come
 * `liveuser_addresses`, `liveuser_locations`, ecc. Il database e' stato
 * inizializzato quando la connessione `geo` veniva dalla config tenant
 * legacy (`config/localhost/database.php`: `geo` con `'prefix' => 'liveuser_'`),
 * mentre a runtime il tenant risolto non dichiara `geo`: TenantServiceProvider
 * la sintetizza copiando la connessione default (sqlite, prefisso vuoto) e i
 * modelli Geo interrogano `addresses`/`locations` senza prefisso
 * ("no such table: addresses (Connection: geo)").
 *
 * Rilanciare `migrate` non basta: le migrazioni di creazione sono gia'
 * registrate e `tableCreate()` e' idempotente sul nome prefissato di allora.
 * Questa migrazione rinomina le tabelle legacy sul nome canonico, senza
 * toccare i dati, solo quando la connessione `geo` non ha prefisso (cioe'
 * quando i modelli cercano i nomi senza prefisso). Se la connessione ha un
 * prefisso dichiarato, il deployment e' coerente cosi' com'e' e non si
 * tocca nulla. Se esistono entrambe le varianti e' un'ambiguità di dati:
 * fail-closed con errore esplicito, fusione manuale, mai scelta silenziosa.
 *
 * Idempotente: rieseguirla dopo l'adozione e' un no-op.
 */
return new class extends Migration
{
    /** @var list<string> */
    private array $tables = [
        'addresses',
        'locations',
        'place_types',
        'places',
        'states',
        'counties',
        'territorial_levels',
        'territorial_level_members',
    ];

    private const string LEGACY_PREFIX = 'liveuser_';

    public function up(): void
    {
        $this->adopt(fromLegacy: true);
    }

    public function down(): void
    {
        $this->adopt(fromLegacy: false);
    }

    private function adopt(bool $fromLegacy): void
    {
        $connection = DB::connection('geo');

        // Connessione con prefisso dichiarato: i modelli risolvono gia' i
        // nomi prefissati, rinominare romperebbe quel deployment.
        if ($connection->getTablePrefix() !== '') {
            return;
        }

        $schema = Schema::connection('geo');

        foreach ($this->tables as $table) {
            $legacy = self::LEGACY_PREFIX.$table;
            [$from, $to] = $fromLegacy ? [$legacy, $table] : [$table, $legacy];

            $fromExists = $schema->hasTable($from);
            $toExists = $schema->hasTable($to);

            if ($fromExists && $toExists) {
                throw new RuntimeException(sprintf(
                    'Geo: esistono sia `%s` sia `%s` sulla connessione `geo`: '
                    .'fusione manuale richiesta, nessuna rinomina automatica.',
                    $legacy,
                    $table,
                ));
            }

            if ($fromExists) {
                $schema->rename($from, $to);
            }
        }
    }
};
