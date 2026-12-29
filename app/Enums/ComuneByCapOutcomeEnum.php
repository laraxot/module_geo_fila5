<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Modules\Geo\Datas\ComuneByCapResult;

/**
 * Esito, e insieme confidenza, della classificazione CAP → comune (module_quaeris_fila5#144).
 *
 * unique:    un solo comune nel catalogo, codice ISTAT assegnato.
 * ambiguous: piu' comuni o dati in conflitto, nessun codice: serve la risoluzione manuale.
 * not_found: nessun comune, o CAP non valido.
 *
 * Quaeris salva questi valori in `contacts.istat_code_outcome`: non rinominarli.
 *
 * @see ComuneByCapResult::$outcome
 * @see ../../../Xot/docs/adr/0053-const-solo-come-ultima-spiaggia.md
 */
enum ComuneByCapOutcomeEnum: string
{
    case UNIQUE = 'unique';
    case AMBIGUOUS = 'ambiguous';
    case NOT_FOUND = 'not_found';
}
