<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Livelli territoriali oltre al catalogo ISTAT (ATO, distretti, perimetri di rendicontazione):
 * laraxot/module_quaeris_fila5#142 (REQ-11) e #145 (REQ-12, validita' nel tempo).
 * La tabella nasce VUOTA e non c'e' nessun seeder: i perimetri non si inventano.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevel::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('type', 32)->index()->comment('Tipo del livello (ato, distretto...): un dato, non una classe');
            $table->string('code', 32)->comment('Codice del livello, scelto dalla fonte del perimetro');
            $table->string('name');
            $table->date('valid_from')->comment('Primo giorno di validita\' di questa versione');
            $table->date('valid_to')->nullable()->comment('Ultimo giorno di validita\'; null = ancora valida');
            $table->unique(['type', 'code', 'valid_from'], 'territorial_levels_type_code_from_unique');
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Niente soft delete: una versione non si cancella, si chiude con valid_to.
            $this->updateTimestamps($table, false);
        });
    }
};
