<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Appartenenza comune -> livello territoriale, con validita' (REQ-11/12, laraxot/module_quaeris_fila5#142,
 * #145). La chiave del comune e' `Comune.codice` come stringa di sei cifre: un intero perderebbe lo zero
 * iniziale in 7.534 comuni su 7.904. Nessuna chiave esterna verso il catalogo: i comuni stanno in un file
 * JSON (Sushi), non in una tabella.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('territorial_level_id')->index();
            $table->string('comune_code', 6)->index()->comment('Comune.codice (ISTAT, sei cifre, con lo zero iniziale)');
            $table->date('valid_from')->comment('Primo giorno di validita\' dell\'appartenenza');
            $table->date('valid_to')->nullable()->comment('Ultimo giorno di validita\'; null = ancora valida');
            $table->unique(['territorial_level_id', 'comune_code', 'valid_from'], 'territorial_level_members_level_comune_from_unique');
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Niente soft delete: un legame non si cancella, si chiude con valid_to.
            $this->updateTimestamps($table, false);
        });
    }
};
