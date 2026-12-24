<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Modules\Geo\Support\ValidityPeriod;

/**
 * Un livello territoriale oltre a regione/provincia/comune del catalogo ISTAT: un ATO, un distretto, un
 * bacino, un perimetro di rendicontazione (REQ-11, laraxot/module_quaeris_fila5#142).
 *
 * Il tipo e' un dato (`type`), non un nome di classe: aggiungere un tipo e' una riga, non una migrazione.
 * La tabella parte VUOTA: i perimetri reali li fornisce chi li possiede (Viveracqua, i gestori, l'ente
 * di governo dell'ambito) e si caricano con `geo:territory:import`.
 *
 * Una riga e' una VERSIONE del livello: stesso `type` + `code`, `valid_from` diverso. Quando un perimetro
 * cambia si chiude la versione con `valid_to` e se ne apre un'altra, mai si riscrive (#145).
 *
 * @property string $id
 * @property string $type tipo del livello (`ato`, `distretto`...), minuscolo
 * @property string $code codice del livello, scelto dalla fonte del perimetro
 * @property string $name
 * @property string|null $source fonte del perimetro (ente, atto, data), dichiarata da chi carica il file
 * @property string $valid_from `Y-m-d`
 * @property string|null $valid_to `Y-m-d`, ultimo giorno di validita'; null = ancora valida
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @mixin \Eloquent
 */
class TerritorialLevel extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'type',
        'code',
        'name',
        'source',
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
     * @return HasMany<TerritorialLevelMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(TerritorialLevelMember::class, 'territorial_level_id');
    }
}
