<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Un'appartenenza senza il suo livello non deve esistere (quinto giro
 * laraxot/module_quaeris_fila5#142): lo schema di test aveva gia la FK,
 * la migrazione di produzione no, e una riga manuale orfana veniva
 * saltata in silenzio dall'import mentre il comune risultava non
 * assegnato senza motivo. Additiva e idempotente:
 * se in tabella ci sono gia orfani la migrazione fallisce nominando il
 * vincolo, e si correggono le righe prima di rilanciarla. Nessuna
 * cancellazione a cascata: una versione non si cancella, si chiude.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        if ($this->getConn()->hasForeignKey($this->getTable(), ['territorial_level_id'])) {
            return;
        }

        $this->tableUpdate(static function (Blueprint $table): void {
            $table->foreign('territorial_level_id')->references('id')->on('territorial_levels');
        });
    }
};
