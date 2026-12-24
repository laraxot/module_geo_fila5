<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Fonte dichiarata del perimetro + una sola versione per (tipo, codice, inizio validita'):
 * issue #142 (REQ-11). La tabella e' vuota: nessun perimetro inventato, la fonte si
 * dichiara riga per riga quando arrivano i dati ufficiali (decisione #70).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevel::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('source')) {
                $table->string('source')->nullable()->comment('Fonte ufficiale del perimetro (ente + atto/data)');
            }

            if (! $this->hasIndex('territorial_levels_type_code_from_unique')) {
                $table->unique(['type', 'code', 'valid_from'], 'territorial_levels_type_code_from_unique');
            }
        });
    }
};
