<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Tabella del ramo territoriale legacy `states` (module_quaeris_fila5#146).
 * D46, decisione delegata opzione B: il modello e' stato rimosso (nessun
 * lettore applicativo in questo repo ne' negli altri progetti laraxot
 * censiti), ma tabella e migrazione restano: i dati in produzione non si
 * cancellano da una migrazione storica e una nuova installazione deve
 * poter ricreare lo schema identico. Per questo la migrazione non dipende
 * piu' dal modello rimosso (XotBaseMigration lo istanziava) ed e' una
 * migrazione Laravel semplice sulla connessione `geo`, idempotente come
 * prima (tableCreate/tableUpdate): crea se assente, aggiunge le colonne
 * di audit mancanti se presente.
 */
return new class extends Migration
{
    public function up(): void
    {
        $schema = Schema::connection('geo');
        if (! $schema->hasTable('states')) {
            $schema->create('states', function (Blueprint $table): void {
                $table->id();
                $table->string('state')->comment('Nome dello stato/regione');
                $table->string('state_code', 10)->nullable()->index()->comment('Codice dello stato/regione');
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->softDeletes();
                $table->unsignedBigInteger('deleted_by')->nullable();
            });

            return;
        }

        $missing = array_values(array_filter(
            ['created_at', 'updated_at', 'updated_by', 'created_by', 'deleted_at', 'deleted_by'],
            static fn (string $column): bool => ! $schema->hasColumn('states', $column),
        ));
        if ($missing !== []) {
            $schema->table('states', function (Blueprint $table) use ($missing): void {
                foreach ($missing as $column) {
                    if (str_ends_with($column, '_at')) {
                        $table->timestamp($column)->nullable();
                    } else {
                        $table->unsignedBigInteger($column)->nullable();
                    }
                }
            });
        }
    }
};
