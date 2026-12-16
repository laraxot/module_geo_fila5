<?php

declare(strict_types=1);

namespace Modules\Geo\Actions;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Modules\Geo\Datas\ComuneByCapResult;
use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match_all;
use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Ricava comuni candidati da CAP, nome dichiarato o indirizzo testuale
 * (module_quaeris_fila5#144).
 *
 * Un CAP puo' coprire piu' comuni: restituisce lista ordinata, non un unico
 * match forzato. L'ambiguità si restringe solo con un dato locale dichiarato:
 * il nome del comune, oppure il nome di un solo candidato presente
 * nell'indirizzo testuale. Nessuna geocodifica esterna: un indirizzo senza
 * CAP non viene risolto (il nome di una via puo' essere il nome di un comune,
 * e indovinare non e' una regola di gara).
 */
final class GetComuneByCapAction
{
    use QueueableAction;

    /**
     * @return Collection<int, Comune>
     */
    public function execute(string $cap): Collection
    {
        $normalized = self::normalizeCap($cap);
        if ($normalized === '') {
            return collect();
        }

        return Comune::all()
            ->filter(static function (Comune $comune) use ($normalized): bool {
                // Confronto esatto sul singolo CAP, mai str_contains sul testo
                // (module_quaeris_fila5#144): una sequenza a cavallo fra due
                // CAP concatenati non e' una corrispondenza.
                $caps = $comune->cap;
                if (is_string($caps)) {
                    $caps = preg_split('/\D+/', $caps);
                }
                if (! is_array($caps)) {
                    return false;
                }
                foreach ($caps as $value) {
                    if (! is_scalar($value)) {
                        continue;
                    }
                    $candidate = preg_replace('/\D+/', '', (string) $value) ?? '';
                    if ($candidate !== '' && strlen($candidate) <= 5
                        && str_pad($candidate, 5, '0', STR_PAD_LEFT) === $normalized) {
                        return true;
                    }
                }

                return false;
            })
            ->sortBy(static fn (Comune $c): string => (string) ($c->nome ?? ''))
            ->values();
    }

    /**
     * Codice ISTAT a 6 cifre se e solo se il CAP risolve un unico comune.
     */
    public function uniqueIstatCode(string $cap): ?string
    {
        $matches = $this->execute($cap);
        if ($matches->count() !== 1) {
            return null;
        }

        $codice = $matches->first()?->codice;
        if (! is_string($codice) || $codice === '') {
            return null;
        }

        return str_pad($codice, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Classifica un CAP con esito tassonomizzato e tracciabile (module_quaeris_fila5#144):
     * `unique` (un solo comune: codice assegnato), `ambiguous` (piu' comuni: nessun codice,
     * candidati per la risoluzione manuale, mai il primo a caso), `not_found` (nessun comune
     * o CAP non valido). Regola e fonte stanno nell'esito: e' un dato di gara, va difeso.
     * Nessuna chiamata esterna: la corrispondenza viene dal catalogo locale.
     *
     * Se il CAP e' ambiguo, `$comuneNome` (nome dichiarato dal gestore) o
     * `$indirizzo` (testo in cui compare il nome di un solo candidato) possono
     * restringerlo a un comune: la regola nell'esito dichiara quale dei due
     * ha deciso. Se nessuno dei due distingue, resta `ambiguous`.
     */
    public function classify(string $cap, ?string $comuneNome = null, ?string $indirizzo = null): ComuneByCapResult
    {
        $normalized = self::normalizeCap($cap);
        $matches = $normalized === '' ? collect() : $this->execute($cap);

        return $this->result($normalized, $matches, ComuneByCapResult::RULE_CAP, $comuneNome, $indirizzo);
    }

    /**
     * Classifica un indirizzo testuale senza servizi esterni (#144): si legge
     * il CAP come token isolato di cinque cifre e si applica la stessa regola
     * del CAP, con il testo come possibile disambiguatore fra candidati.
     * Nessun CAP nel testo, o piu' CAP distinti: nessun codice assegnato
     * (`not_found` / `ambiguous`), mai una geocodifica a pagamento di PII.
     */
    public function classifyAddress(string $indirizzo): ComuneByCapResult
    {
        $found = [];
        preg_match_all('/(?<!\d)(\d{5})(?!\d)/', $indirizzo, $found);
        $caps = array_values(array_unique($found[1] ?? []));

        if ($caps === []) {
            return new ComuneByCapResult(
                cap: '',
                outcome: ComuneByCapResult::OUTCOME_NOT_FOUND,
                istatCode: null,
                candidates: [],
                rule: ComuneByCapResult::RULE_CAP_INDIRIZZO,
                source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
            );
        }

        if (count($caps) > 1) {
            $candidates = [];
            foreach ($caps as $cap) {
                foreach ($this->execute($cap) as $comune) {
                    $candidates[(string) ($comune->codice ?? '')] = [
                        'codice' => (string) ($comune->codice ?? ''),
                        'nome' => (string) ($comune->nome ?? ''),
                    ];
                }
            }

            return new ComuneByCapResult(
                cap: '',
                outcome: ComuneByCapResult::OUTCOME_AMBIGUOUS,
                istatCode: null,
                candidates: array_values($candidates),
                rule: ComuneByCapResult::RULE_CAP_INDIRIZZO,
                source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
            );
        }

        return $this->result(
            $caps[0],
            $this->execute($caps[0]),
            ComuneByCapResult::RULE_CAP_INDIRIZZO,
            null,
            $indirizzo,
        );
    }

    /**
     * Classifica il nome del comune dichiarato dal gestore (#144):
     * corrispondenza esatta normalizzata (maiuscole, accenti, apostrofi)
     * contro il catalogo. Un nome condiviso da piu' comuni e' `ambiguous`,
     * un nome assente e' `not_found`: nessuna somiglianza approssimata.
     */
    public function classifyByComuneName(string $comuneNome): ComuneByCapResult
    {
        $normalized = self::normalizeText($comuneNome);
        $matches = $normalized === '' ? collect() : Comune::all()
            ->filter(static fn (Comune $comune): bool => self::normalizeText((string) ($comune->nome ?? '')) === $normalized)
            ->sortBy(static fn (Comune $c): string => (string) ($c->codice ?? ''))
            ->values();

        return $this->result('', $matches, ComuneByCapResult::RULE_COMUNE_NOME, null, null);
    }

    /**
     * @param  Collection<int, Comune>  $matches
     */
    private function result(string $cap, Collection $matches, string $rule, ?string $comuneNome, ?string $indirizzo): ComuneByCapResult
    {
        $candidates = [];
        foreach ($matches as $comune) {
            $candidates[] = [
                'codice' => (string) ($comune->codice ?? ''),
                'nome' => (string) ($comune->nome ?? ''),
            ];
        }

        $chosen = $matches->count() === 1 ? $matches->first() : null;

        if ($matches->count() > 1 && $comuneNome !== null && trim($comuneNome) !== '') {
            $named = $matches->filter(
                static fn (Comune $comune): bool => self::normalizeText((string) ($comune->nome ?? '')) === self::normalizeText($comuneNome),
            );
            if ($named->count() === 1) {
                $chosen = $named->first();
                $rule = ComuneByCapResult::RULE_CAP_COMUNE;
            }
        }

        if ($chosen === null && $matches->count() > 1 && $indirizzo !== null && trim($indirizzo) !== '') {
            $text = ' '.self::normalizeText($indirizzo).' ';
            $named = $matches->filter(static function (Comune $comune) use ($text): bool {
                $name = self::normalizeText((string) ($comune->nome ?? ''));

                return $name !== '' && str_contains($text, ' '.$name.' ');
            });
            if ($named->count() === 1) {
                $chosen = $named->first();
                $rule = ComuneByCapResult::RULE_CAP_INDIRIZZO;
            }
        }

        $outcome = match (true) {
            $chosen !== null => ComuneByCapResult::OUTCOME_UNIQUE,
            $matches->count() > 1 => ComuneByCapResult::OUTCOME_AMBIGUOUS,
            default => ComuneByCapResult::OUTCOME_NOT_FOUND,
        };

        $istatCode = null;
        if ($chosen !== null) {
            $codice = (string) ($chosen->codice ?? '');
            if ($codice !== '') {
                $istatCode = str_pad($codice, 6, '0', STR_PAD_LEFT);
            }
        }

        return new ComuneByCapResult(
            cap: $cap,
            outcome: $outcome,
            istatCode: $istatCode,
            candidates: $candidates,
            rule: $rule,
            source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
        );
    }

    /**
     * Normalizzazione per confrontare nomi e indirizzi: minuscole, accenti
     * rimossi, ogni non-alfanumerico (apostrofi compresi) diventa uno spazio.
     * "Sant'Angelo" e "SANT ANGELO" devono incontrarsi; "Milano" dentro
     * "Milanovecchio" no, perche' il confronto e' a frase intera.
     */
    public static function normalizeText(string $text): string
    {
        $ascii = Str::ascii(mb_strtolower(trim($text)));
        $spaced = preg_replace('/[^a-z0-9]+/', ' ', $ascii) ?? '';

        return trim(preg_replace('/\s+/', ' ', $spaced) ?? '');
    }

    /**
     * Prime 5 cifre dell'input; stringa vuota se le cifre sono meno di 5.
     */
    private static function normalizeCap(string $cap): string
    {
        $digits = preg_replace('/\D+/', '', $cap) ?? '';
        if (strlen($digits) < 5) {
            return '';
        }

        return substr($digits, 0, 5);
    }
}
