<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Modules\Geo\Datas\ComuneByCapResult;

/**
 * Regola che ha classificato il comune (module_quaeris_fila5#144): viaggia con l'esito, e' un dato di gara.
 *
 * cap:           uguaglianza del CAP normalizzato con le liste del catalogo.
 * cap_comune:    CAP ambiguo ristretto dal nome del comune dichiarato dal gestore.
 * cap_indirizzo: CAP (ed eventuale nome candidato) letti da un indirizzo testuale, in locale.
 * comune_nome:   nome del comune dichiarato, corrispondenza esatta e univoca nel catalogo.
 *
 * @see ComuneByCapResult::$rule
 * @see ../../../Xot/docs/adr/0053-const-solo-come-ultima-spiaggia.md
 */
enum ComuneByCapRuleEnum: string
{
    case CAP = 'cap';
    case CAP_COMUNE = 'cap_comune';
    case CAP_INDIRIZZO = 'cap_indirizzo';
    case COMUNE_NOME = 'comune_nome';
}
