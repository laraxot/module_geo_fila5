<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Livelli territoriali configurabili (issue #81, story Geo 053): `type` e' la dimensione (`ato`, ...),
 * `code` l'unita' (`A1`, ...). Una versione nuova si aggiunge chiudendo la vecchia con `valid_to`.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevel::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('type', 32)->index()->comment('Tipo di livello (ato, ...)');
            $table->string('code')->comment('Codice del livello (A1, ...)');
            $table->string('name')->comment('Nome del livello');
            $table->date('valid_from')->comment('Inizio validita (Y-m-d, inclusa)');
            $table->date('valid_to')->nullable()->comment('Fine validita (Y-m-d, inclusa); null = aperta');
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Non duplicare timestamps - updateTimestamps() gestisce timestamps e soft deletes
            $this->updateTimestamps($table, true);
        });
    }
};
