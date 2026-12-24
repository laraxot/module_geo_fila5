<?php

declare(strict_types=1);

namespace Modules\Geo\Console\Commands;

use Illuminate\Console\Command;
use Modules\Geo\Actions\Territory\ImportTerritorialLevelsAction;

use function Safe\file_get_contents;

/**
 * Carica i perimetri territoriali (ATO, distretti...) da un CSV (laraxot/module_quaeris_fila5#142).
 * Senza `--apply` controlla soltanto e non scrive. Se una riga e' scartata non scrive niente.
 */
final class ImportTerritorialLevelsCommand extends Command
{
    protected $signature = 'geo:territory:import
                            {kind : levels (tipo;codice;nome;valid_from;valid_to) oppure members (tipo;codice;comune;valid_from;valid_to)}
                            {file : Percorso del CSV}
                            {--apply : Scrive davvero; senza, e\' solo una prova}
                            {--source= : Fonte del perimetro (ente, atto, data): obbligatoria per scrivere, livelli e appartenenze}';

    protected $description = 'Carica i perimetri territoriali da CSV, in prova di default e tutto-o-niente';

    public function handle(ImportTerritorialLevelsAction $import): int
    {
        $kind = $this->argument('kind');
        $file = $this->argument('file');
        if (! in_array($kind, ['levels', 'members'], true) || ! is_string($file) || ! is_file($file)) {
            $this->error('Uso: geo:territory:import levels|members <file.csv>. Il file deve esistere.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $source = $this->option('source');
        $source = is_string($source) ? trim($source) : '';
        // Un perimetro senza fonte non si scrive (#142): chi lo legge non saprebbe di chi fidarsi.
        // Vale anche per `members`: l'appartenenza comune -> ATO e' il perimetro vero, non un dettaglio.
        if ($apply && $source === '') {
            $this->error('Per scrivere serve --source="ente, atto, data": la fonte del perimetro va dichiarata.');

            return self::FAILURE;
        }
        // Fonte travestita (terzo giro #142): un segnaposto non dichiara
        // niente, e si rifiuta qui con un errore leggibile; l'Action
        // ripete il controllo per le chiamate dirette.
        if ($source !== '' && ! ImportTerritorialLevelsAction::sourceIsDeclared($source)) {
            $this->error('La fonte va dichiarata per intero: --source="ente, atto, data con anno". Un segnaposto non e\' una fonte.');

            return self::FAILURE;
        }

        $result = $import->execute($kind, file_get_contents($file), $apply, $source === '' ? null : $source);

        $this->line(sprintf(
            '%s: %d da creare, %d da aggiornare, %d invariate, %d scartate. %s',
            $result['kind'],
            $result['created'],
            $result['updated'],
            $result['unchanged'],
            count($result['rejected']),
            $result['applied'] ? 'SCRITTO.' : 'Non scritto.',
        ));

        foreach ($result['rejected'] as $rejected) {
            $this->error("riga {$rejected['line']}: {$rejected['reason']}");
        }

        if ($result['rejected'] !== []) {
            $this->warn('Nessuna riga e\' stata scritta: correggi il file e rilancia.');

            return self::FAILURE;
        }

        if (! $result['applied'] && ($result['created'] + $result['updated']) > 0) {
            $this->info('Prova riuscita. Rilancia con --apply per scrivere.');
        }

        return self::SUCCESS;
    }
}
