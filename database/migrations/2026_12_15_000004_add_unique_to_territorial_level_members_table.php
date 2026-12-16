<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Una sola appartenenza per (livello, comune, inizio validita'): issue #142 (REQ-11).
 * Un cambio di perimetro chiude la riga con `valid_to` e ne apre un'altra.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TerritorialLevelMember::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasIndex('territorial_level_members_level_comune_from_unique')) {
                $table->unique(['territorial_level_id', 'comune_code', 'valid_from'], 'territorial_level_members_level_comune_from_unique');
            }
        });
    }
};
