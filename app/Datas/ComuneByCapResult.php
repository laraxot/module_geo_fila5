<?php

declare(strict_types=1);

namespace Modules\Geo\Datas;

use Modules\Geo\Enums\ComuneByCapOutcomeEnum;
use Modules\Geo\Enums\ComuneByCapRuleEnum;
use Spatie\LaravelData\Data;

/**
 * Esito tassonomizzato della classificazione CAP → comune (module_quaeris_fila5#144).
 *
 * `outcome` e' anche la confidenza, come da decision doc (`issue-144-cap-comune-resolver-decision.md`):
 * `unique` (un solo comune nel catalogo), `ambiguous` (CAP su piu' comuni: nessun codice
 * assegnato, i candidati servono alla risoluzione manuale), `not_found` (nessun comune,
 * o CAP non valido). Regola e fonte viaggiano con l'esito: e' un dato di gara, va difeso.
 */
class ComuneByCapResult extends Data
{
    /**
     * Fonte della corrispondenza: catalogo locale dei comuni (comuni-istat.json, nessun servizio esterno).
     *
     * @see ../../../Xot/docs/adr/0053-const-solo-come-ultima-spiaggia.md — una sola fonte: un enum a un caso non aggiunge niente
     */
    public const string SOURCE_COMUNE_CATALOG = 'comune_catalog';

    /**
     * @param  string  $cap  CAP normalizzato (prime 5 cifre), o stringa vuota se l'input non ne aveva 5.
     * @param  string|null  $istatCode  Codice ISTAT a 6 cifre: valorizzato solo con `unique`.
     * @param  list<array{codice: string, nome: string}>  $candidates  Comuni candidati (vuota con `not_found`).
     * @param  string  $source  Da dove viene la corrispondenza (`SOURCE_*`).
     */
    public function __construct(
        public readonly string $cap,
        public readonly ComuneByCapOutcomeEnum $outcome,
        public readonly ?string $istatCode,
        public readonly array $candidates,
        public readonly ComuneByCapRuleEnum $rule,
        public readonly string $source,
    ) {
    }

    public function isUnique(): bool
    {
        return $this->outcome === ComuneByCapOutcomeEnum::UNIQUE;
    }

    public function isAmbiguous(): bool
    {
        return $this->outcome === ComuneByCapOutcomeEnum::AMBIGUOUS;
    }

    public function isNotFound(): bool
    {
        return $this->outcome === ComuneByCapOutcomeEnum::NOT_FOUND;
    }
}
