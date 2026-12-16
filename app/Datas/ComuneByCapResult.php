<?php

declare(strict_types=1);

namespace Modules\Geo\Datas;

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
    public const string OUTCOME_UNIQUE = 'unique';

    public const string OUTCOME_AMBIGUOUS = 'ambiguous';

    public const string OUTCOME_NOT_FOUND = 'not_found';

    /** Regola di classificazione: uguaglianza del CAP normalizzato con le liste del catalogo. */
    public const string RULE_CAP = 'cap';

    /** CAP ambiguo ristretto dal nome del comune dichiarato dal gestore (#144). */
    public const string RULE_CAP_COMUNE = 'cap_comune';

    /** CAP (ed eventuale nome candidato) letti da un indirizzo testuale, in locale (#144). */
    public const string RULE_CAP_INDIRIZZO = 'cap_indirizzo';

    /** Nome del comune dichiarato, corrispondenza esatta e univoca nel catalogo (#144). */
    public const string RULE_COMUNE_NOME = 'comune_nome';

    /** Fonte della corrispondenza: catalogo locale dei comuni (comuni-istat.json, nessun servizio esterno). */
    public const string SOURCE_COMUNE_CATALOG = 'comune_catalog';

    /**
     * @param  string  $cap  CAP normalizzato (prime 5 cifre), o stringa vuota se l'input non ne aveva 5.
     * @param  string  $outcome  Uno dei tre `OUTCOME_*`.
     * @param  string|null  $istatCode  Codice ISTAT a 6 cifre: valorizzato solo con `unique`.
     * @param  list<array{codice: string, nome: string}>  $candidates  Comuni candidati (vuota con `not_found`).
     * @param  string  $rule  Quale regola ha classificato (`RULE_*`).
     * @param  string  $source  Da dove viene la corrispondenza (`SOURCE_*`).
     */
    public function __construct(
        public readonly string $cap,
        public readonly string $outcome,
        public readonly ?string $istatCode,
        public readonly array $candidates,
        public readonly string $rule,
        public readonly string $source,
    ) {}

    public function isUnique(): bool
    {
        return $this->outcome === self::OUTCOME_UNIQUE;
    }

    public function isAmbiguous(): bool
    {
        return $this->outcome === self::OUTCOME_AMBIGUOUS;
    }

    public function isNotFound(): bool
    {
        return $this->outcome === self::OUTCOME_NOT_FOUND;
    }
}
