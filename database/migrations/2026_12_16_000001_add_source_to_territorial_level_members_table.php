<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Fonte dichiarata anche sull'appartenenza comune -> livello: issue #142 (REQ-11).
 * Il livello dichiarava la sua fonte dal 16/12, ma il perimetro vero e' l'appartenenza:
 * senza questa colonna un file `members` poteva spostare un comune di ATO senza lasciare
 * scritto in base a quale atto. Additiva e nullable: le righe esistenti restano senza fonte
 * finche' chi le ha caricate non la dichiara rilanciando il file con `--source`.
 * Nessun perimetro inventato: la tabella resta vuota finche' non arrivano i dati ufficiali (#70).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('source')) {
                $table->string('source')->nullable()->comment('Fonte ufficiale dell appartenenza (ente + atto/data)');
            }
        });
    }
};
