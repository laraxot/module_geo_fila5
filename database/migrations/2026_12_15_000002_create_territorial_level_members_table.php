<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Appartenenza dei comuni ai livelli territoriali (issue #81, story Geo 053): `comune_code` e'
 * `Comune.codice` (sei cifre ISTAT). Un cambio di perimetro chiude la riga con `valid_to` e ne apre
 * un'altra: le righe non si riscrivono.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            // Livello territoriale di appartenenza.
            $table->foreignId('territorial_level_id')->constrained('territorial_levels');
            $table->string('comune_code', 6)->index()->comment('Codice ISTAT del comune (Comune.codice)');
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
