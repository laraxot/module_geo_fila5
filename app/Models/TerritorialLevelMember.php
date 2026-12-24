<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Geo\Support\ValidityPeriod;

/**
 * L'appartenenza di un comune a un livello territoriale, con la sua validita' (REQ-11,
 * laraxot/module_quaeris_fila5#142, #145).
 *
 * La chiave del comune e' `Comune.codice` (stringa di sei cifre, `"028060"`), NON `Locality.id`: i modelli
 * Sushi `Locality`, `Province` e `Region` dichiarano `id` intero e farebbero perdere lo zero iniziale a
 * 7.534 comuni su 7.904. Un comune puo' stare in piu' livelli di tipo diverso (un ATO e un distretto);
 * dentro lo stesso tipo i livelli sono una partizione, cioe' due appartenenze non si sovrappongono
 * (`ImportTerritorialLevelsAction` lo controlla).
 *
 * @property string $id
 * @property int $territorial_level_id
 * @property string $comune_code `Comune.codice`, sei cifre
 * @property string|null $source fonte dell'appartenenza (ente, atto, data), dichiarata da chi carica il file
 * @property string|null $arera_class classe ARERA del comune dichiarata dall'import perimetri Art. 6 (VIV-NT-A06-04)
 * @property string $valid_from `Y-m-d`
 * @property string|null $valid_to `Y-m-d`, ultimo giorno di validita'; null = ancora valida
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read TerritorialLevel|null $level
 *
 * @mixin \Eloquent
 */
class TerritorialLevelMember extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'territorial_level_id',
        'comune_code',
        'source',
        'arera_class',
        'valid_from',
        'valid_to',
    ];

    /** L'intervallo in cui la riga vale (estremi compresi). */
    public function validity(): ValidityPeriod
    {
        // Normalizzata come resolver e validatore (quinto giro #145):
        // una riga manuale con spazi attorno alle date e' la stessa
        // validita', non un errore di formato.
        $from = trim($this->valid_from);
        $to = $this->valid_to === null ? null : trim($this->valid_to);

        return new ValidityPeriod($from, $to === '' ? null : $to);
    }

    /**
     * @return BelongsTo<TerritorialLevel, $this>
     */
    public function level(): BelongsTo
    {
        return $this->belongsTo(TerritorialLevel::class, 'territorial_level_id');
    }
}
