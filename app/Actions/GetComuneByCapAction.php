<?php

declare(strict_types=1);

namespace Modules\Geo\Actions;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Modules\Geo\Datas\ComuneByCapResult;
use Modules\Geo\Enums\ComuneByCapOutcomeEnum;
use Modules\Geo\Enums\ComuneByCapRuleEnum;
use Modules\Geo\Models\Comune;
use Modules\Geo\Rules\ComuneIstatCode;
use Normalizer;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;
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

        $matches = Comune::all()
            ->filter(static function (Comune $comune) use ($normalized): bool {
                // Confronto esatto sul singolo CAP, mai str_contains sul testo
                // (module_quaeris_fila5#144): una sequenza a cavallo fra due
                // CAP concatenati non e' una corrispondenza.
                $rawCaps = $comune->cap;
                if (is_string($rawCaps)) {
                    $rawCaps = [$rawCaps];
                }
                if (! is_array($rawCaps)) {
                    return false;
                }
                foreach ($rawCaps as $value) {
                    if (! \is_string($value) && ! \is_int($value)) {
                        continue;
                    }
                    // Tredicesimo giro (#138): catalogo legacy con piu'
                    // CAP in un solo elemento separati da spazio o slash
                    // (`20998 20999/20997`) non assegnava mai. In un
                    // elemento con piu' token valgono solo CAP interi da
                    // cinque cifre: i frammenti di «2 0094» non sono due
                    // CAP (00002 e 02094) e non assegnano nessun comune.
                    /** @var list<string> $tokens */
                    // Quindicesimo giro (#138): anche underscore, punto,
                    // due punti, bullet e trattino lungo in un elemento.
                    // Quattordicesimo giro (#138): anche trattino, NBSP
                    // e cifre fullwidth in un elemento catalogo
                    // (`20998-20999\u{00A0}20997`, `２０９９６`) non
                    // assegnavano mai. Stessa canonizzazione del campo.
                    $tokens = array_values(array_filter(
                        preg_split('/[,;|\s\/\-_.:\x{2022}\x{2013}\x{2014}]+/u', trim(ComuneIstatCode::canonicalDigits((string) $value))) ?: [],
                        static fn (mixed $token): bool => \is_string($token) && $token !== '',
                    ));
                    foreach ($tokens as $candidate) {
                        if (preg_match('/\A\d{1,5}\z/', $candidate) === 1
                            && (\count($tokens) === 1 || \strlen($candidate) === 5)
                            && str_pad($candidate, 5, '0', STR_PAD_LEFT) === $normalized) {
                            return true;
                        }
                    }
                }

                return false;
            })
            ->sortBy(static fn (Comune $c): string => (string) ($c->nome ?? ''))
            ->values();

        return self::usableCandidates($matches);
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

        $first = $matches->first();

        return $first instanceof Comune ? self::paddedCode($first) : null;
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
        $tokens = self::capTokens($cap);
        if (count($tokens) > 1) {
            // Due CAP distinti nel campo: ambiguo anche se uno solo e' noto,
            // mai il primo a caso (terzo giro #144).
            return $this->ambiguousResult($tokens, ComuneByCapRuleEnum::CAP);
        }

        $normalized = $tokens[0] ?? '';
        $matches = $normalized === '' ? collect() : $this->execute($cap);

        // Quarto giro #144: dati dichiarati in conflitto non si risolvono
        // scegliendo il primo campo. Un indirizzo con un CAP diverso dal
        // campo CAP, o un nome dichiarato che e' univocamente un altro
        // comune, rendono l'esito ambiguo senza codice: la copertura
        // dichiarata non deve poggiare su una scelta silenziosa.
        if ($normalized !== '' && $indirizzo !== null && trim($indirizzo) !== '') {
            $addressCaps = self::capTokens($indirizzo);
            if ($addressCaps !== [] && $addressCaps !== [$normalized]) {
                return $this->ambiguousResult(
                    array_values(array_unique([$normalized, ...$addressCaps])),
                    ComuneByCapRuleEnum::CAP_INDIRIZZO,
                );
            }
        }

        if ($matches->isNotEmpty() && $comuneNome !== null && trim($comuneNome) !== '') {
            $named = $this->classifyByComuneName($comuneNome);
            // Quinto giro #144: anche un nome ambiguo e' un conflitto se
            // nessuno dei suoi candidati e' fra quelli del CAP (nome
            // omonimo di altri comuni dichiarato insieme a un CAP univoco
            // di un terzo comune). Un nome assente dal catalogo resta
            // invece tollerato: puo' essere un refuso, il CAP decide.
            if (self::disjointFromMatches($named, $matches)) {
                return $this->conflictResult($normalized, $matches, $named);
            }
        }

        $result = $this->result($normalized, $matches, ComuneByCapRuleEnum::CAP, $comuneNome, $indirizzo);

        // Localita' dopo il CAP che nomina esattamente un altro comune:
        // stesso conflitto, letto dall'indirizzo invece che dal nome.
        if ($result->isUnique() && $indirizzo !== null && trim($indirizzo) !== '') {
            $locality = self::localityText($indirizzo, $normalized);
            if ($locality !== '') {
                $named = $this->classifyByComuneName($locality);
                if (self::localityConflictsWithChosen($named, $result)) {
                    return $this->conflictResult($normalized, $matches, $named);
                }
            }
        }

        return $result;
    }

    /**
     * Classifica un indirizzo testuale senza servizi esterni (#144): si legge
     * il CAP come token isolato di cinque cifre e si applica la stessa regola
     * del CAP, con il testo come possibile disambiguatore fra candidati.
     * Nessun CAP nel testo, o piu' CAP distinti: nessun codice assegnato
     * (`not_found` / `ambiguous`), mai una geocodifica a pagamento di PII.
     * Il nome del comune dichiarato, se presente, restringe o confligge
     * come nella strada del campo CAP (quinto giro #144).
     */
    public function classifyAddress(string $indirizzo, ?string $comuneNome = null): ComuneByCapResult
    {
        $caps = self::capTokens($indirizzo);

        if ($caps === []) {
            return new ComuneByCapResult(
                cap: '',
                outcome: ComuneByCapOutcomeEnum::NOT_FOUND,
                istatCode: null,
                candidates: [],
                rule: ComuneByCapRuleEnum::CAP_INDIRIZZO,
                source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
            );
        }

        if (count($caps) > 1) {
            return $this->ambiguousResult($caps, ComuneByCapRuleEnum::CAP_INDIRIZZO);
        }

        $matches = $this->execute($caps[0]);

        // Quinto giro #144: il nome dichiarato accompagna anche la strada
        // dell'indirizzo. Prima `classifyAddress` lo ignorava: indirizzo
        // che risolve Bresso + nome dichiarato Milano assegnava Bresso in
        // silenzio, lo stesso conflitto che il campo CAP dichiara ambiguo.
        // Qui il nome puo' restringere un CAP ambiguo (regola cap_comune)
        // o entrare in conflitto, mai essere ignorato.
        if ($matches->isNotEmpty() && $comuneNome !== null && trim($comuneNome) !== '') {
            $named = $this->classifyByComuneName($comuneNome);
            if (self::disjointFromMatches($named, $matches)) {
                return $this->conflictResult($caps[0], $matches, $named);
            }
        }

        $result = $this->result(
            $caps[0],
            $matches,
            ComuneByCapRuleEnum::CAP_INDIRIZZO,
            $comuneNome,
            $indirizzo,
        );

        // Localita' dopo il CAP che nomina esattamente un altro comune:
        // conflitto, come nel campo CAP separato (quarto giro #144).
        if ($result->isUnique()) {
            $locality = self::localityText($indirizzo, $caps[0]);
            if ($locality !== '') {
                $named = $this->classifyByComuneName($locality);
                if (self::localityConflictsWithChosen($named, $result)) {
                    return $this->conflictResult($caps[0], $matches, $named);
                }
            }
        }

        return $result;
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
            ->filter(static fn (Comune $comune): bool => self::nameMatches((string) ($comune->nome ?? ''), $comuneNome))
            ->sortBy(static fn (Comune $c): string => (string) ($c->codice ?? ''))
            ->values();

        return $this->result('', self::usableCandidates($matches), ComuneByCapRuleEnum::COMUNE_NOME, null, null);
    }

    /**
     * @param  Collection<int, Comune>  $matches
     */
    private function result(string $cap, Collection $matches, ComuneByCapRuleEnum $rule, ?string $comuneNome, ?string $indirizzo): ComuneByCapResult
    {
        $candidates = [];
        foreach ($matches as $comune) {
            $candidates[] = [
                'codice' => self::paddedCode($comune) ?? (string) ($comune->codice ?? ''),
                'nome' => (string) ($comune->nome ?? ''),
            ];
        }

        $chosen = $matches->count() === 1 ? $matches->first() : null;

        if ($matches->count() > 1 && $comuneNome !== null && trim($comuneNome) !== '') {
            $named = $matches->filter(
                static fn (Comune $comune): bool => self::nameMatches((string) ($comune->nome ?? ''), $comuneNome),
            );
            if ($named->count() === 1) {
                $chosen = $named->first();
                $rule = ComuneByCapRuleEnum::CAP_COMUNE;
            }
        }

        if ($chosen === null && $matches->count() > 1 && $indirizzo !== null && trim($indirizzo) !== '') {
            // Solo la localita': il testo dopo il CAP, o dopo l'ultima
            // virgola se il CAP sta nel campo separato. Una via intitolata
            // a un comune candidato ("Via Milano 1, 20100") non e' la
            // localita' e non disambigua (quarto giro #144).
            $text = ' '.self::normalizeText(self::localityText($indirizzo, $cap)).' ';
            $named = $matches->filter(static function (Comune $comune) use ($text): bool {
                $name = self::normalizeText((string) ($comune->nome ?? ''));

                return $name !== '' && str_contains($text, ' '.$name.' ');
            });
            if ($named->count() === 1) {
                $chosen = $named->first();
                $rule = ComuneByCapRuleEnum::CAP_INDIRIZZO;
            }
        }

        // Un codice catalogo malformato non e' un ISTAT: l'univoco senza codice
        // valido e' «non trovato», mai un'assegnazione inventata in copertura.
        $istatCode = $chosen !== null ? self::paddedCode($chosen) : null;
        $outcome = match (true) {
            $istatCode !== null => ComuneByCapOutcomeEnum::UNIQUE,
            $chosen === null && $matches->count() > 1 => ComuneByCapOutcomeEnum::AMBIGUOUS,
            default => ComuneByCapOutcomeEnum::NOT_FOUND,
        };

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
        // Fullwidth e legature sono lo stesso nome per chi legge: senza NFKC
        // un nome dichiarato fullwidth aggirava il conflitto col CAP (#138).
        $text = self::normalizeUnicode($text);
        // Sesto giro (#138): gli invisibili di larghezza zero spezzavano
        // il nome («Mil\u{200B}ano» -> «mil ano») e il conflitto col CAP
        // spariva: sono lo stesso nome per chi legge.
        $text = self::stripInvisibles($text);
        $ascii = Str::ascii(mb_strtolower(trim($text)));
        $spaced = preg_replace('/[^a-z0-9]+/', ' ', $ascii) ?? '';

        return trim(preg_replace('/\s+/', ' ', $spaced) ?? '');
    }

    public static function containsCapToken(string $text): bool
    {
        return self::capTokens($text) !== [];
    }

    /**
     * Gruppi distinti di esattamente cinque cifre isolate (terzo giro #144).
     * Una sequenza piu' lunga (`200911`) non contiene un CAP: prendere le
     * prime cinque cifre assegnava un comune vero a un dato sbagliato, e un
     * indirizzo nel campo CAP (`Via Roma 12, 35031`) diventava `12350`.
     * Stessa regola per campo CAP e indirizzo testuale.
     *
     * @return list<string>
     */
    private static function capTokens(string $text): array
    {
        // Cifre fullwidth sono lo stesso CAP per chi legge (sesto giro #138):
        // senza NFKC un indirizzo con CAP fullwidth non assegnava, mentre il
        // nome fullwidth confliggeva gia' col CAP dal quinto giro.
        // Undicesimo giro (#138): gli invisibili dentro le cifre
        // («20\u{200B}091») spezzavano il token CAP: nessuna assegnazione
        // e nessun conflitto con la localita', mentre nel nome erano gia'
        // rimossi dal sesto giro. Stessa rimozione qui e in localityText,
        // cosi' CAP e localita' si leggono sullo stesso testo pulito.
        $text = self::stripInvisibles(self::normalizeUnicode($text));
        $found = [];
        preg_match_all('/(?<!\d)(\d{5})(?!\d)/', $text, $found, PREG_OFFSET_CAPTURE);
        $valid = [];
        $fragments = [];
        foreach ($found[1] ?? [] as [$token, $offset]) {
            if (self::isNumericFragment($text, $offset, \strlen($token))) {
                $fragments[] = $token;
            } else {
                $valid[] = $token;
            }
        }
        $valid = array_values(array_unique($valid));
        // Un frammento da solo non e' un CAP (`20091.5`); accanto a un CAP
        // vero distinto e' un secondo dato malformato in conflitto, non da
        // ignorare assegnando il primo.
        $fragments = array_values(array_unique($fragments));
        if ($valid === [] && \count($fragments) > 1) {
            // Due CAP distinti separati da slash restano ambigui, come prima.
            return $fragments;
        }
        foreach ($fragments as $fragment) {
            if ($valid !== [] && ! \in_array($fragment, $valid, true)) {
                $valid[] = $fragment;
            }
        }

        return $valid;
    }

    /**
     * Cinque cifre attaccate a un altro frammento numerico (`20091.5`,
     * `12/20091`, `20091-1`) non sono un CAP isolato. La virgola prima del
     * CAP resta punteggiatura d'indirizzo (`Via Roma 12,20091`).
     */
    private static function isNumericFragment(string $text, int $offset, int $length): bool
    {
        $afterOffset = $offset + $length;
        $after = $afterOffset < \strlen($text) ? $text[$afterOffset] : '';
        $afterThat = $afterOffset + 1 < \strlen($text) ? $text[$afterOffset + 1] : '';

        // Sesto giro (#138): cinque cifre attaccate a lettere
        // (ABC20091XYZ, 20091MI) o a un frammento con separatori nuovi
        // (20091+1, 1+20091, 20091#1) sono un identificativo, non un
        // CAP isolato: la copertura puo' scendere su dati incollati.
        $beforeChar = $offset > 0 ? mb_substr(substr($text, 0, $offset), -1) : '';
        $afterChar = $afterOffset < \strlen($text) ? mb_substr(substr($text, $afterOffset), 0, 1) : '';
        if (($beforeChar !== '' && preg_match('/\p{L}/u', $beforeChar) === 1)
            || ($afterChar !== '' && preg_match('/\p{L}/u', $afterChar) === 1)) {
            return true;
        }

        // Undicesimo giro (#138): anche `20091;1`, `20091|1`, `20091~1`,
        // `20091=1` (e `1|20091`, `1=20091`) sono frammenti di un dato piu'
        // lungo, come `20091.5` e `20091+1`: assegnavano in silenzio.
        // Dodicesimo giro (#144): l'insieme e' simmetrico e completo
        // (`1;20091`, `1\20091`, `1*20091`, `20091&1`, `1%20091`):
        // prima il lato sinistro mancava `;` e altri separatori e il
        // frammento assegnava il comune in silenzio.
        // Tredicesimo giro (#144): anche parentesi, virgolette e separatori
        // unicode (punto mediano, trattino lungo, bullet) attaccano il CAP
        // a un frammento numerico: `1)20091`, `1"20091`, `1\u{00B7}20091`
        // assegnavano in silenzio. `(20091) Bresso` resta un indirizzo:
        // oltre la parentesi non c'e' una cifra. Confronto sul carattere
        // intero, non sul byte: i separatori unicode sono multibyte.
        // Quattordicesimo giro cluster CV (#144): anche virgolette
        // tipografiche, guillemets e segni (×, §, °) attaccano il CAP
        // a un frammento: `1’20091` assegnava in silenzio.
        $separators = './-:_+#@;|~=\\*&%$^`\'!?()[]{}<>"'."\u{00B7}\u{2022}\u{2010}\u{2011}\u{2012}\u{2013}\u{2014}\u{2015}\u{00A6}\u{2018}\u{2019}\u{201C}\u{201D}\u{00AB}\u{00BB}\u{2039}\u{203A}\u{00D7}\u{00F7}\u{00B0}\u{00A7}\u{00B6}\u{2020}\u{2021}\u{2190}\u{2192}\u{2032}\u{2033}\u{2030}\u{00A1}\u{00BF}";
        $beforeThatChar = $offset > 0 ? mb_substr(substr($text, 0, $offset), -2, 1) : '';
        $afterThatChar = $afterOffset < strlen($text) ? mb_substr(substr($text, $afterOffset), 1, 1) : '';

        return ($beforeChar !== '' && str_contains($separators, $beforeChar) && ctype_digit($beforeThatChar))
            || ($afterChar !== '' && str_contains($separators, $afterChar) && ctype_digit($afterThatChar))
            || ($after === ',' && ctype_digit($afterThat));
    }

    /**
     * Il CAP normalizzato se e solo se l'input contiene un unico token CAP.
     */
    private static function normalizeCap(string $cap): string
    {
        $tokens = self::capTokens($cap);

        return count($tokens) === 1 ? $tokens[0] : '';
    }

    /**
     * Candidati utilizzabili: codice ISTAT numerico (mai `unique` senza
     * codice ne' un codice inventato con padding di lettere) e una sola
     * riga per comune, cosi' un catalogo con duplicati non crea ambiguita'
     * fra un comune e se stesso (quarto giro #144).
     *
     * @param  Collection<int, Comune>  $matches
     * @return Collection<int, Comune>
     */
    private static function usableCandidates(Collection $matches): Collection
    {
        // Sesto giro #138: la coerenza del quinto giro (codice duplicato o
        // malformato escluso da copertura, gerarchia e codice gestore) vale
        // anche per l'assegnazione da CAP/nome. Prima questa strada assegnava
        // un codice duplicato nel catalogo (primo nome in ordine alfabetico)
        // che poi la copertura dichiarava `invalid`: assegnazione e report
        // si contraddicevano sullo stesso contatto.
        $duplicated = self::duplicatedCatalogCodes();
        $seen = [];
        $usable = [];
        foreach ($matches as $comune) {
            $code = self::paddedCode($comune);
            if ($code === null || isset($seen[$code]) || isset($duplicated[$code])) {
                continue;
            }
            $seen[$code] = true;
            $usable[] = $comune;
        }

        return collect($usable);
    }

    /**
     * Codici ISTAT elencati piu' di una volta nel catalogo intero: ambiguita'
     * alla sorgente, come in `CountUnclassifiedContactsByCustomerAction::catalogSet()`.
     *
     * @return array<string, true>
     */
    private static function duplicatedCatalogCodes(): array
    {
        $seen = [];
        $duplicated = [];
        foreach (Comune::all() as $comune) {
            $code = self::paddedCode($comune);
            if ($code === null) {
                continue;
            }
            if (isset($seen[$code])) {
                $duplicated[$code] = true;
            }
            $seen[$code] = true;
        }

        return $duplicated;
    }

    /**
     * Invisibili che non cambiano cio' che si legge: larghezza zero, soft
     * hyphen, word joiner, BOM, marchi e controlli bidi. Nel nome li
     * toglieva gia' il sesto giro (#138); dall'undicesimo anche dentro le
     * cifre del CAP e nel segmento localita'.
     */
    private static function stripInvisibles(string $text): string
    {
        // Dodicesimo giro (#138): anche U+2061-U+2064 (operatori
        // invisibili), U+206A-U+206F e i variation selector U+FE00-U+FE0F
        // spezzavano CAP e nome restando invisibili a chi legge.
        $text = str_replace([
            "\u{00AD}", "\u{034F}", "\u{061C}", "\u{180E}",
            "\u{200B}", "\u{200C}", "\u{200D}", "\u{200E}", "\u{200F}",
            "\u{202A}", "\u{202B}", "\u{202C}", "\u{202D}", "\u{202E}",
            "\u{2060}", "\u{2061}", "\u{2062}", "\u{2063}", "\u{2064}",
            "\u{2066}", "\u{2067}", "\u{2068}", "\u{2069}",
            "\u{206A}", "\u{206B}", "\u{206C}", "\u{206D}", "\u{206E}", "\u{206F}",
            "\u{FE00}", "\u{FE01}", "\u{FE02}", "\u{FE03}", "\u{FE04}", "\u{FE05}",
            "\u{FE06}", "\u{FE07}", "\u{FE08}", "\u{FE09}", "\u{FE0A}", "\u{FE0B}",
            "\u{FE0C}", "\u{FE0D}", "\u{FE0E}", "\u{FE0F}", "\u{FEFF}",
        ], '', $text);

        // Tredicesimo giro (#144): tag Unicode, braille vuoto, filler
        // Hangul e annotazioni interlineari spezzavano nome e CAP restando
        // invisibili a chi legge (`Mil\u{E0061}ano` aggirava il conflitto).
        // Quattordicesimo giro cluster CV (#144): filler Hangul
        // jungseong, selettori mongoli, controlli shorthand/musicali,
        // speciali e selettori di variazione supplementari spezzavano
        // nome e CAP come i tag del tredicesimo giro.
        return preg_replace('/[\x{115F}\x{1160}\x{17B4}\x{17B5}\x{180B}-\x{180F}\x{2065}\x{2800}\x{3164}\x{FFA0}\x{FFF0}-\x{FFFC}\x{FFFE}\x{FFFF}\x{1BCA0}-\x{1BCA3}\x{1D173}-\x{1D182}\x{E0000}\x{E0001}\x{E0020}-\x{E007F}\x{E0100}-\x{E01EF}]/u', '', $text) ?? $text;
    }

    /** NFKC se possibile: fullwidth e legature diventano la forma ASCII. */
    private static function normalizeUnicode(string $text): string
    {
        if (mb_check_encoding($text, 'UTF-8') && class_exists(Normalizer::class)) {
            $normalized = Normalizer::normalize($text, Normalizer::FORM_KC);
            $text = \is_string($normalized) ? $normalized : $text;
        }

        // Invisibili dentro un CAP (undicesimo giro #144): "20\u{200B}091"
        // e' lo stesso CAP per chi legge; senza toglierli il token non si
        // leggeva e un indirizzo con CAP diverso dal campo non confliggeva.
        // Cifre decimali Unicode (dodicesimo giro #143): un CAP
        // arabo-indico validava nel campo ma non classificava.
        $text = ComuneIstatCode::asciiDigits(self::stripInvisibles($text));

        // Tredicesimo giro (#138): trattini unicode (en/em dash, minus
        // U+2212) sono lo stesso separatore del trattino ASCII.
        return str_replace(
            ["\u{2010}", "\u{2011}", "\u{2012}", "\u{2013}", "\u{2014}", "\u{2015}", "\u{2212}", "\u{FE58}", "\u{FE63}", "\u{FF0D}"],
            '-',
            $text,
        );
    }

    private static function paddedCode(Comune $comune): ?string
    {
        $raw = $comune->codice ?? null;
        if (! \is_string($raw) && ! \is_int($raw)) {
            return null;
        }
        // Solo sei cifre esatte (sesto giro #138): un codice catalogo corto
        // (`15032`, zero perso) o con spazi non si paddava in un ISTAT che
        // copertura, gerarchia e `ComuneIstatCode` non conoscono.
        $codice = (string) $raw;
        if (preg_match('/\A\d{6}\z/', $codice) !== 1) {
            return null;
        }

        return $codice;
    }

    /**
     * Nome dichiarato uguale al nome di catalogo, con eventuali code
     * normali (sigla provincia e/o "Italia": "Milano (MI), Italia"):
     * scrittura normale negli indirizzi del gestore, stesso comune
     * (quarto e sesto giro #144).
     */
    private static function nameMatches(string $catalogName, string $declared): bool
    {
        $catalog = self::normalizeText($catalogName);
        $declaredNormalized = self::normalizeText($declared);
        if ($catalog === '' || $declaredNormalized === '') {
            return false;
        }
        if (self::namesEqual($catalog, $declaredNormalized)) {
            return true;
        }
        // Code normali di un indirizzo completo, anche in combinazione:
        // "Milano MI", "Milano (MI), Italia", "Milano, Italia" (sesto giro
        // #144: con la coda Italia il nome non corrispondeva a nessun
        // comune, veniva tollerato come refuso e il conflitto col CAP
        // spariva). Si tolgono solo code note, mai parole del nome.
        // Prefissi normali di un nome dichiarato (undicesimo giro #144):
        // "Comune di Milano" / "Citta' di Milano" sono Milano; prima non
        // corrispondevano a nessun comune, venivano tollerati come refuso
        // e il conflitto col CAP spariva.
        // Tredicesimo giro (#138): anche «Provincia di Milano» e
        // «Citta' metropolitana di Milano» dichiarati da soli sono
        // Milano; prima erano tollerati come refuso e il conflitto
        // col CAP spariva.
        foreach (['comune di ', 'citta di ', 'localita di ', 'provincia di ', 'citta metropolitana di ', 'municipio di '] as $prefix) {
            if (str_starts_with($declaredNormalized, $prefix)) {
                $declaredNormalized = substr($declaredNormalized, strlen($prefix));
                break;
            }
        }
        if (self::namesEqual($catalog, $declaredNormalized)) {
            return true;
        }

        $parts = explode(' ', $declaredNormalized);
        // Code regione/paese in inglese (undicesimo giro #144): "Milano,
        // Lombardia" e "Milano, Italy" sono scritture normali del gestore.
        // Si toglie solo una coda nota intera e solo se resta un nome: il
        // confronto esatto sopra ha gia' protetto un catalogo che finisce
        // davvero con quella parola.
        $regionTails = ['valle d aosta vallee d aoste', 'valle d aosta', 'trentino alto adige sudtirol', 'trentino alto adige', 'friuli venezia giulia', 'emilia romagna', 'piemonte', 'lombardia', 'veneto', 'liguria', 'toscana', 'umbria', 'marche', 'lazio', 'abruzzo', 'molise', 'campania', 'puglia', 'basilicata', 'calabria', 'sicilia', 'sardegna', 'alto adige', 'sudtirol', 'trentino', 'vallee d aoste', 'friuli', 'venezia giulia', 'emilia', 'romagna', 'italy', 'lombardy', 'piedmont', 'tuscany', 'sicily', 'sardinia', 'apulia', 'venetia', 'south tyrol', 'trentino south tyrol', 'aosta valley'];
        while (count($parts) > 1) {
            $joined = implode(' ', $parts);
            // Coda provincia/citta' metropolitana (dodicesimo giro #144):
            // "Milano, provincia di Milano" e' Milano; prima non
            // corrispondeva a nessun comune, veniva tollerata come
            // refuso e il conflitto col CAP spariva.
            foreach ([' provincia di ', ' citta metropolitana di '] as $marker) {
                $position = strpos($joined, $marker);
                if ($position !== false && $position > 0) {
                    $parts = explode(' ', substr($joined, 0, $position));

                    continue 2;
                }
            }
            $stripped = false;
            foreach ($regionTails as $tail) {
                if (str_ends_with($joined, ' '.$tail)) {
                    $parts = explode(' ', substr($joined, 0, -strlen($tail) - 1));
                    $stripped = true;
                    break;
                }
            }
            if ($stripped) {
                continue;
            }
            $last = (string) end($parts);
            if ($last !== 'italia' && $last !== 'it' && strlen($last) !== 2) {
                break;
            }
            array_pop($parts);
        }

        if (self::namesEqual($catalog, implode(' ', $parts))) {
            return true;
        }

        // Sigla provincia davanti alla localita' (dodicesimo giro #138):
        // «20091 (MI) Milano» e «20091 MI Milano» sono scritture
        // normali; prima la localita' non corrispondeva a nessun comune,
        // veniva tollerata come refuso e il conflitto col CAP spariva.
        // Solo sigle provincia vere, mai una parola qualsiasi di due lettere.
        $province = ['ag', 'al', 'an', 'ao', 'ap', 'aq', 'ar', 'at', 'av', 'ba', 'bg', 'bi', 'bl', 'bn', 'bo', 'br', 'bs', 'bt', 'bz', 'ca', 'cb', 'ce', 'ch', 'cl', 'cn', 'co', 'cr', 'cs', 'ct', 'cz', 'en', 'fc', 'fe', 'fg', 'fi', 'fm', 'fr', 'ge', 'go', 'gr', 'im', 'is', 'kr', 'lc', 'le', 'li', 'lo', 'lt', 'lu', 'mb', 'mc', 'me', 'mi', 'mn', 'mo', 'ms', 'mt', 'na', 'no', 'nu', 'or', 'pa', 'pc', 'pd', 'pe', 'pg', 'pi', 'pn', 'po', 'pr', 'pt', 'pu', 'pv', 'pz', 'ra', 'rc', 're', 'rg', 'ri', 'rm', 'rn', 'ro', 'sa', 'si', 'so', 'sp', 'sr', 'ss', 'su', 'sv', 'ta', 'te', 'tn', 'to', 'tp', 'tr', 'ts', 'tv', 'ud', 'va', 'vb', 'vc', 've', 'vi', 'vr', 'vt', 'vv'];

        return \count($parts) > 1
            && \in_array($parts[0], $province, true)
            && self::namesEqual($catalog, implode(' ', \array_slice($parts, 1)));
    }

    /**
     * Nomi normalizzati uguali token per token, con le abbreviazioni
     * normali dei santi (dodicesimo giro #138): «S. Angelo» e'
     * Sant'Angelo, «Sta. Maria» Santa Maria. Solo l'abbreviazione e'
     * elastica: San e Santa per esteso restano distinti, cosi' un nome
     * dichiarato Santa X continua a confliggere con un CAP di San X.
     */
    private static function namesEqual(string $a, string $b): bool
    {
        $tokensA = explode(' ', $a);
        $tokensB = explode(' ', $b);
        if (\count($tokensA) !== \count($tokensB)) {
            return false;
        }
        // Esonimi inglesi delle grandi citta' (tredicesimo giro #138):
        // «Milan» dichiarato con un CAP di un altro comune era tollerato
        // come refuso e il conflitto spariva, come gia' per la coda
        // regione/paese in inglese dell'undicesimo giro.
        $exonyms = [
            'milan' => 'milano', 'turin' => 'torino', 'florence' => 'firenze',
            'venice' => 'venezia', 'naples' => 'napoli', 'genoa' => 'genova',
            'rome' => 'roma', 'padua' => 'padova', 'syracuse' => 'siracusa',
            'mantua' => 'mantova', 'leghorn' => 'livorno',
            // Esonimi tedeschi (quattordicesimo giro #138): Mailand
            // dichiarato con un CAP di un altro comune era tollerato
            // come refuso e il conflitto spariva, come per Milan.
            'mailand' => 'milano', 'venedig' => 'venezia',
            'florenz' => 'firenze', 'neapel' => 'napoli',
            'genua' => 'genova', 'bozen' => 'bolzano',
            'trient' => 'trento',
            // Esonimi francesi/spagnoli/portoghesi (quindicesimo giro
            // #138): Venise/Florencia/Venecia/Napoles/Padoue/Padua
            // dichiarati con un CAP di un altro comune erano tollerati
            // come refuso e il conflitto spariva, come per Milan.
            'venise' => 'venezia', 'genes' => 'genova',
            'padoue' => 'padova', 'florencia' => 'firenze',
            'venecia' => 'venezia', 'napoles' => 'napoli',
            'veneza' => 'venezia',
            'florenca' => 'firenze', 'milao' => 'milano',
            'turim' => 'torino',
        ];
        $abbreviations = [
            's' => ['san', 'santa', 'santo', 'sant'],
            'sta' => ['santa'],
            'sto' => ['santo'],
            'ss' => ['santi', 'sante'],
        ];
        foreach ($tokensA as $i => $tokenA) {
            $tokenB = $tokensB[$i];
            if ($tokenA === $tokenB) {
                continue;
            }
            if (\in_array($tokenB, $abbreviations[$tokenA] ?? [], true)
                || \in_array($tokenA, $abbreviations[$tokenB] ?? [], true)
                || ($exonyms[$tokenA] ?? null) === $tokenB
                || ($exonyms[$tokenB] ?? null) === $tokenA) {
                continue;
            }

            return false;
        }

        return true;
    }

    /**
     * Il segmento localita' di un indirizzo: dopo il CAP se il CAP e' nel
     * testo (o prima del CAP nel formato "citta', CAP", sesto giro #144),
     * altrimenti dopo l'ultima virgola. Senza virgola e senza CAP non
     * c'e' un segmento localita' distinguibile dalla via.
     */
    private static function localityText(string $indirizzo, string $cap): string
    {
        $indirizzo = self::stripInvisibles(self::normalizeUnicode($indirizzo));
        if ($cap !== '' && preg_match('/(?<!\d)'.preg_quote($cap, '/').'(?!\d)/', $indirizzo, $m, PREG_OFFSET_CAPTURE) === 1
            && isset($m[0][1])) {
            $after = trim(substr($indirizzo, $m[0][1] + strlen($cap)));
            if ($after !== '') {
                return $after;
            }

            // Formato "citta', CAP" (sesto giro #144): la localita' sta nel
            // segmento prima del CAP ("Via Roma 1, Milano, 20091"). Vale
            // solo un segmento senza cifre e senza prefisso stradale:
            // "Via Milano 1" resta una via intitolata, non una localita'.
            $before = rtrim(substr($indirizzo, 0, $m[0][1]), " \t,;");
            $separator = max(strrpos($before, ','), strrpos($before, ';'));
            $segment = trim($separator === false ? $before : substr($before, $separator + 1));
            $firstWord = explode(' ', self::normalizeText($segment))[0] ?? '';
            $streetPrefixes = ['via', 'viale', 'piazza', 'corso', 'strada', 'vicolo', 'largo', 'lungomare', 'contrada', 'salita', 'discesa', 'traversa'];
            if ($segment === '' || preg_match('/\d/', $segment) === 1 || in_array($firstWord, $streetPrefixes, true)) {
                return '';
            }

            return $segment;
        }
        $comma = strrpos($indirizzo, ',');

        return $comma === false ? '' : trim(substr($indirizzo, $comma + 1));
    }

    /**
     * La localita' letta dall'indirizzo e' un comune vero ma non e' quello
     * scelto (sesto giro #144): il confronto e' col codice assegnato, non
     * con tutti i candidati del CAP. Con CAP condiviso ristretto dal nome
     * dichiarato a Milano e localita' Sesto San Giovanni (anch'essa fra i
     * candidati) prima assegnava Milano in silenzio. Localita' omonima che
     * include il scelto, o assente dal catalogo, non e' un conflitto.
     */
    private static function localityConflictsWithChosen(ComuneByCapResult $named, ComuneByCapResult $result): bool
    {
        if ($named->candidates === [] || $result->istatCode === null) {
            return false;
        }
        foreach ($named->candidates as $candidate) {
            if ($candidate['codice'] === $result->istatCode) {
                return false;
            }
        }

        return true;
    }

    /**
     * Il nome dichiarato e' un comune vero (uno o piu' omonimi) ma nessuno
     * dei suoi candidati e' fra quelli del CAP: conflitto, non scelta
     * silenziosa (quinto giro #144). Nome assente dal catalogo = nessun
     * candidato = nessun conflitto: puo' essere un refuso.
     *
     * @param  Collection<int, Comune>  $matches
     */
    private static function disjointFromMatches(ComuneByCapResult $named, Collection $matches): bool
    {
        if ($named->candidates === []) {
            return false;
        }
        $matchCodes = $matches->map(static fn (Comune $c): ?string => self::paddedCode($c))->all();
        foreach ($named->candidates as $candidate) {
            if (in_array($candidate['codice'], $matchCodes, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Conflitto fra CAP e nome/localita' dichiarati: ambiguo senza codice,
     * candidati di entrambe le strade per la risoluzione manuale.
     *
     * @param  Collection<int, Comune>  $matches
     */
    private function conflictResult(string $cap, Collection $matches, ComuneByCapResult $named): ComuneByCapResult
    {
        $candidates = [];
        foreach ($matches as $comune) {
            $code = self::paddedCode($comune);
            if ($code !== null) {
                $candidates[$code] = ['codice' => $code, 'nome' => (string) ($comune->nome ?? '')];
            }
        }
        foreach ($named->candidates as $candidate) {
            $candidates[$candidate['codice']] = $candidate;
        }

        return new ComuneByCapResult(
            cap: $cap,
            outcome: ComuneByCapOutcomeEnum::AMBIGUOUS,
            istatCode: null,
            candidates: array_values($candidates),
            rule: ComuneByCapRuleEnum::CAP_COMUNE,
            source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
        );
    }

    /**
     * Piu' CAP distinti: esito ambiguo senza codice, candidati uniti per la
     * risoluzione manuale.
     *
     * @param  list<string>  $caps
     */
    private function ambiguousResult(array $caps, ComuneByCapRuleEnum $rule): ComuneByCapResult
    {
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
            outcome: ComuneByCapOutcomeEnum::AMBIGUOUS,
            istatCode: null,
            candidates: array_values($candidates),
            rule: $rule,
            source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
        );
    }
}
