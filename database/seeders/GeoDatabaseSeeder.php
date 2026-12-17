<?php

declare(strict_types=1);

namespace Modules\Geo\Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Orchestratore Geo — N modelli owner = N {Model}Seeder (regola Laraxot).
 *
 * D46 (laraxot/module_quaeris_fila5#146, opzione B su delega): State/County,
 * ramo morto della gerarchia legacy a tabelle (nessun lettore applicativo,
 * censimento in TerritorialHierarchyCanonicalTest e negli altri progetti
 * laraxot), sono stati rimossi come codice (modelli, policy, factory,
 * seeder). La gerarchia canonica e' il catalogo Sushi/JSON piu'
 * TerritorialLevel (ADR 0009). Restano solo le tabelle e le migrazioni
 * storiche plain, per i dati in produzione.
 */
class GeoDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->command !== null) {
            $this->command->info('GeoDatabaseSeeder: entity seeders…');
        }

        $this->call([
            AddressSeeder::class,
            ComuneSeeder::class,
            ComuneJsonSeeder::class,
            LocalitySeeder::class,
            LocationSeeder::class,
            PlaceSeeder::class,
            PlaceTypeSeeder::class,
            ProvinceSeeder::class,
            RegionSeeder::class,
        ]);

        if ($this->command !== null) {
            $this->command->info('GeoDatabaseSeeder: completato.');
        }
    }
}
