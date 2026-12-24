<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Classe ARERA del comune nell'appartenenza al livello (VIV-NT-A06-04,
 * quaeris-tv/base_quaeris_fila5#1284, story Quaeris 6128). L'import dei
 * perimetri Art. 6 controllava la classe contro quelle dichiarate e poi la
 * perdeva: non c'era una colonna dove scriverla. Additiva e nullable: le
 * appartenenze esistenti restano senza classe finche' un import la dichiara.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('arera_class')) {
                $table->string('arera_class', 64)->nullable()->comment('Classe ARERA dichiarata dall import perimetri');
            }
        });
    }
};
