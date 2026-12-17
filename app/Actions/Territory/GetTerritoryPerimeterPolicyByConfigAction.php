<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Modello e fonte dei perimetri territoriali: decisione D5
 * (laraxot/module_quaeris_fila5#142, #146; Marco 2026-12-17 «decidi te»).
 *
 * Default configurabile e reversibile (`geo.config.territory_perimeters`):
 * - gerarchia canonica unica: catalogo comuni (regione/provincia/comune)
 *   piu' livelli versionati `territorial_levels`/`territorial_level_members`
 *   con tipo come dato; la gerarchia legacy (State/County/Place...) non e'
 *   una fonte per i perimetri e nessun nuovo lettore la allarga (#146);
 * - tipi di default: `ato`, `distretto`, `bacino`,
 *   `perimetro_rendicontazione`; tipi custom solo se dichiarati in
 *   configurazione (`custom_types`), mai accettati da un file a sorpresa;
 * - fonte obbligatoria e dichiarata (ente, atto, data) da un soggetto
 *   competente: ente di governo dell'ambito, gestore, ARERA o atto
 *   regionale (`source_kinds` configurabile).
 *
 * Nessun perimetro ufficiale e' incluso nel prodotto
 * (`official_perimeters_bundled=false`): le tabelle partono vuote e i
 * perimetri ATO reali li carica chi li possiede con la fonte dichiarata.
 * Una configurazione invalida (tipo riservato del catalogo, fonte non
 * obbligatoria, nessuna fonte ammessa) e' un blocker nominato, e
 * l'import rifiuta i tipi non dichiarati: fail-closed.
 */
final class GetTerritoryPerimeterPolicyByConfigAction
{
    use QueueableAction;

    /** @var list<string> */
    public const array DEFAULT_TYPES = ['ato', 'distretto', 'bacino', 'perimetro_rendicontazione'];

    /** @var list<string> */
    public const array DEFAULT_SOURCE_KINDS = ['ente_governo_ambito', 'gestore', 'arera', 'atto_regionale'];

    /**
     * @var list<string> tipi gia' nel catalogo comuni (e sinonimi/legacy):
     *                   non sono perimetri, riaprono la gerarchia fissa
     *                   con altro nome (D64 #142)
     */
    public const array RESERVED_TYPES = [
        'comune', 'comuni', 'provincia', 'province', 'provincie',
        'regione', 'regioni', 'municipio', 'municipi', 'citta',
        'state', 'county', 'place', 'city', 'town',
        // Stessi livelli nel vocabolario Geo (lang boundary:
        // region=Regione, municipality=Comune, D97 #142).
        'region', 'regions', 'municipality', 'municipalities',
        'municipalita',
        // Livelli restanti dello stesso vocabolario (D121 #142:
        // country=Paese, district=Distretto gia' di default,
        // neighborhood=Quartiere, postal_code=CAP) e in italiano
        // stato/paese/citta_metropolitana (sostituisce la provincia):
        // dichiarati custom riaprivano la gerarchia con altro nome.
        'country', 'stato', 'paese', 'nazione',
        'citta_metropolitana', 'area_metropolitana',
        'district', 'districts', 'quartiere', 'quartieri',
        'neighborhood', 'neighborhoods', 'postal_code', 'cap',
        // Livelli sotto il comune e resto del vocabolario boundary
        // (D137 #142: frazione/circoscrizione, electoral/custom
        // generico di boundary_types) e localita/locality.
        'frazione', 'frazioni', 'circoscrizione', 'circoscrizioni',
        'localita', 'locality', 'electoral', 'elettorale',
        'custom', 'personalizzato',
        // Aggettivi degli stessi livelli e restanti forme inglesi/
        // sotto-comunali (D153 #142): `comunale`/`regionale` e
        // `counties`/`villages` riaprivano la gerarchia del catalogo
        // con altro nome, il token esatto non li vedeva.
        'comunale', 'comunali', 'provinciale', 'provinciali',
        'regionale', 'regionali', 'municipale', 'municipali',
        'statale', 'statali', 'nazionale', 'nazionali',
        'metropolitano', 'metropolitana', 'metropoli', 'capoluogo',
        'borgo', 'borghi', 'villaggio', 'villaggi', 'rione', 'rioni',
        'contrada', 'contrade',
        'provinces', 'counties', 'cities', 'towns', 'village',
        'villages', 'borough', 'boroughs', 'ward', 'wards',
        'suburb', 'suburbs', 'hamlet', 'hamlets', 'township',
        'townships',
        // Stessi livelli con altro nome (D169 #142): contea/
        // cantone/dipartimento, comunita' montana, ente locale,
        // NUTS/LAU, codice ISTAT, sezione censuaria, area urbana
        // e comprensorio/circondario riaprivano la gerarchia del
        // catalogo come `comunale`/`counties` in D153.
        'contea', 'contee', 'cantone', 'cantoni', 'dipartimento',
        'dipartimenti', 'comunita', 'comunita_montana', 'ente_locale',
        'nuts', 'nuts1', 'nuts2', 'nuts3', 'lau', 'istat',
        'codice_istat', 'censuaria', 'censuarie', 'sezione_censuaria',
        'urbano', 'urbana', 'urbani', 'urbane', 'area_urbana',
        'comprensorio', 'comprensori', 'circondario', 'circondari',
        'mandamento', 'mandamenti', 'borgata', 'borgate', 'sobborgo',
        'sobborghi', 'hinterland', 'conurbazione', 'parrocchia',
        'parrocchie', 'diocesi',
    ];

    /**
     * @param  array<string, mixed>|null  $configured  configurazione `territory_perimeters`; null = quella viva
     * @return array{
     *     canonical_hierarchy: string,
     *     default_types: list<string>,
     *     custom_types: list<string>,
     *     allowed_types: list<string>,
     *     source_required: bool,
     *     source_kinds: list<string>,
     *     official_perimeters_bundled: bool,
     *     blockers: list<string>
     * }
     */
    public function execute(?array $configured = null): array
    {
        $blockers = [];
        if ($configured === null) {
            $live = config('geo.config.territory_perimeters');
            if ($live !== null && ! is_array($live)) {
                // Configurazione viva non-array assorbita dai default
                // (D64 #142): creduta configurata, era un valore
                // sbagliato. Chiave assente (null) resta default.
                $blockers[] = 'perimeter_policy_invalid';
                $live = [];
            }
            /** @var array<string, mixed> $config */
            $config = $live ?? [];
        } else {
            $config = $configured;
        }

        // Coerenza dichiarata (D35 #142): una chiave ignota (`custom_type`
        // singolare, `official_perimeters_bundled=true`) ignorata in
        // silenzio faceva credere configurato cio' che non lo era.
        foreach (array_keys($config) as $key) {
            if (! in_array($key, ['default_types', 'custom_types', 'source_required', 'source_kinds'], true)) {
                $blockers[] = 'perimeter_policy_unknown_key';
            }
        }

        // Null esplicito non e' chiave assente (D55 #142): `??` lo
        // trasformava in default creduto configurato, senza blocker.
        $defaultTypes = $this->typeList(
            array_key_exists('default_types', $config) ? $config['default_types'] : self::DEFAULT_TYPES,
            $blockers,
        );
        $customTypes = $this->typeList(
            array_key_exists('custom_types', $config) ? $config['custom_types'] : [],
            $blockers,
        );
        if ($defaultTypes === []) {
            $blockers[] = 'perimeter_default_types_missing';
        }
        if (array_intersect($defaultTypes, $customTypes) !== []) {
            // Stesso tipo dichiarato due volte: una delle due liste
            // non e' quella che chi configura crede (D35 #142).
            $blockers[] = 'perimeter_policy_duplicated';
        }
        $allowed = array_values(array_unique([...$defaultTypes, ...$customTypes]));

        $sourceRequired = array_key_exists('source_required', $config) ? $config['source_required'] : true;
        if ($sourceRequired !== true) {
            // La fonte dichiarata e' il criterio #142: spegnerla da
            // configurazione renderebbe ufficiale un perimetro anonimo.
            $blockers[] = 'perimeter_source_must_be_required';
            $sourceRequired = true;
        }
        // Le fonti non sono tipi (D153 #142): `atto_regionale` porta
        // il token riservato `regionale` ma e' un soggetto competente,
        // la guardia sui livelli del catalogo vale solo per i tipi.
        $sourceKinds = $this->typeList(
            array_key_exists('source_kinds', $config) ? $config['source_kinds'] : self::DEFAULT_SOURCE_KINDS,
            $blockers,
            reservedCheck: false,
        );
        // Soggetti competenti (D64 #142): la configurazione puo' solo
        // restringere l'elenco, non inventare un soggetto competente
        // (`blog` rendeva ufficiale un perimetro anonimo con etichetta).
        $incompetent = array_values(array_diff($sourceKinds, self::DEFAULT_SOURCE_KINDS));
        if ($incompetent !== []) {
            $blockers[] = 'perimeter_source_kind_not_competent';
            $sourceKinds = array_values(array_diff($sourceKinds, $incompetent));
        }
        if ($sourceKinds === []) {
            $blockers[] = 'perimeter_source_kinds_missing';
        }

        return [
            'canonical_hierarchy' => 'catalogo_comuni_e_livelli_versionati',
            'default_types' => $defaultTypes,
            'custom_types' => $customTypes,
            'allowed_types' => $allowed,
            'source_required' => $sourceRequired,
            'source_kinds' => $sourceKinds,
            'official_perimeters_bundled' => false,
            'blockers' => array_values(array_unique($blockers)),
        ];
    }

    /** Il tipo (in qualunque forma canonica) e' dichiarato dalla policy viva? */
    public function typeIsAllowed(string $type): bool
    {
        $policy = $this->execute();

        return $policy['blockers'] === [] && in_array(self::canonicalType($type), $policy['allowed_types'], true);
    }

    /** Stessa identita' del validatore righe: NFKC, minuscolo, niente formato. */
    public static function canonicalType(string $type): string
    {
        $canonical = trim($type);
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            if (is_string($normalized)) {
                $canonical = $normalized;
            }
        }
        $canonical = preg_replace('/\p{Cf}/u', '', $canonical) ?? $canonical;

        return mb_strtolower(trim($canonical));
    }

    /**
     * Token riservato concatenato senza underscore (D137 #142):
     * camelCase `comuneCustom`/`tipoRegione` in forma canonica e'
     * `comunecustom`/`tiporegione` e l'explode su '_' di D121 non
     * vedeva il livello del catalogo. Si toglie un affisso generico
     * (custom/tipo/area/zona...) da testa o coda della forma senza
     * separatori: se resta un riservato, e' lo stesso livello con
     * altro nome. `distretto_idrico`/`zona_operativa` restano tipi
     * custom veri: tolto l'affisso non resta nessun riservato.
     */
    private static function isConcatenatedReserved(string $type): bool
    {
        $squashed = str_replace('_', '', $type);
        $reserved = array_map(
            static fn (string $reservedType): string => str_replace('_', '', $reservedType),
            self::RESERVED_TYPES,
        );
        // Affissi concatenati restanti (D169 #142):
        // `supercomune`/`microcomune`/`comunevero` sono lo stesso
        // livello con un prefisso/suffisso nuovo.
        foreach (['custom', 'personalizzato', 'tipo', 'type', 'livello', 'level', 'area', 'zona', 'ambito', 'perimetro', 'nuovo', 'new', 'super', 'micro', 'macro', 'mega', 'mini', 'vero', 'vera', 'nuova', 'vecchio', 'vecchia'] as $affix) {
            // Forma senza separatori: affisso a testa o a coda.
            if (str_starts_with($squashed, $affix)
                && self::isReservedWord(substr($squashed, strlen($affix)), $reserved)) {
                return true;
            }
            if (str_ends_with($squashed, $affix)
                && self::isReservedWord(substr($squashed, 0, -strlen($affix)), $reserved)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Parola riservata anche in forma leet (D153 #142): `c0mune`,
     * `regi0ne`, `pr0vincia` sono lo stesso livello del catalogo con
     * le cifre al posto delle lettere; la regex dei tipi le ammette
     * e il token esatto non le vedeva.
     *
     * @param  list<string>  $reserved
     */
    private static function isReservedWord(string $word, array $reserved): bool
    {
        // Leet con 1 per la i (D169 #142): `reg1one`/`prov1ncia`
        // sono lo stesso livello, la mappa con 1=l non li vedeva.
        return in_array($word, $reserved, true)
            || in_array(strtr($word, ['0' => 'o', '1' => 'l', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't']), $reserved, true)
            || in_array(strtr($word, ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't']), $reserved, true);
    }

    /**
     * @param  list<string>  $blockers
     * @return list<string>
     */
    private function typeList(mixed $value, array &$blockers, bool $reservedCheck = true): array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            // Forma associativa non e' una lista di tipi (D35 #142).
            $blockers[] = 'perimeter_policy_invalid';

            return [];
        }
        $types = [];
        foreach ($value as $item) {
            if (! is_string($item)) {
                $blockers[] = 'perimeter_policy_invalid';

                continue;
            }
            $type = self::canonicalType($item);
            // Token riservato composto (D121 #142): comune_custom e
            // tipo_regione sono lo stesso livello del catalogo con un
            // affisso, l'esatto riservato si aggirava con un underscore.
            $reservedToken = $reservedCheck && (self::isReservedWord($type, self::RESERVED_TYPES)
                || array_any(
                    explode('_', $type),
                    static fn (string $token): bool => self::isReservedWord($token, self::RESERVED_TYPES),
                )
                || self::isConcatenatedReserved($type));
            if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) !== 1 || $reservedToken) {
                $blockers[] = 'perimeter_policy_invalid';

                continue;
            }
            if (in_array($type, $types, true)) {
                // Duplicato canonico (`ato`/`ATO`) dedupato in silenzio
                // nascondeva una configurazione incoerente (D35 #142).
                $blockers[] = 'perimeter_policy_duplicated';

                continue;
            }
            $types[] = $type;
        }

        return $types;
    }
}
