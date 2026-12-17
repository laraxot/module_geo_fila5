<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Unit\Datas;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Model;
use Modules\Geo\Datas\LocationData;
use Modules\Geo\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Spatie\LaravelData\Normalizers\ArrayableNormalizer;
use Spatie\LaravelData\Normalizers\ModelNormalizer;
use Spatie\LaravelData\Support\DataConfig;

use function Safe\json_encode;

/*
 * Contratto della DTO canonica di posizione (module_quaeris_fila5#146).
 * `Datas/LocationData` e' l'unica classe in produzione che rappresenta una posizione:
 * le due copie legacy (`Datas/LocationDTO`, `DataTransferObjects/LocationDTO`) erano
 * referenziate solo dai rispettivi test e sono state rimosse (story Geo 0061).
 */

uses(TestCase::class);

describe('LocationData (canonica, #146)', function () {
    test('can be instantiated with required fields only', function () {
        $data = new LocationData(
            latitude: 41.9028,
            longitude: 12.4964,
        );

        Assert::assertSame(41.9028, $data->latitude);
        Assert::assertSame(12.4964, $data->longitude);
        Assert::assertNull($data->name);
        Assert::assertNull($data->address);
    });

    test('can be instantiated with optional name and address', function () {
        $data = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        Assert::assertSame('Milano', $data->name);
        Assert::assertSame('Via Roma', $data->address);
    });

    test('toArray preserves the position contract', function () {
        $data = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        Assert::assertSame([
            'latitude' => 45.4654,
            'longitude' => 9.1866,
            'name' => 'Milano',
            'address' => 'Via Roma',
        ], $data->toArray());
    });

    test('fromArray builds the DTO and defaults missing optionals to null', function () {
        $data = LocationData::fromArray([
            'latitude' => 41.9028,
            'longitude' => 12.4964,
        ]);

        Assert::assertSame(41.9028, $data->latitude);
        Assert::assertSame(12.4964, $data->longitude);
        Assert::assertNull($data->name);
        Assert::assertNull($data->address);
    });

    test('fromArray/toArray round-trip is lossless', function () {
        $original = new LocationData(
            latitude: 45.4654,
            longitude: 9.1866,
            name: 'Milano',
            address: 'Via Roma',
        );

        $restored = LocationData::fromArray($original->toArray());

        Assert::assertSame($original->toArray(), $restored->toArray());
    });

    test('coordinate fuori range o non finite sono rifiutate, confini inclusi', function () {
        $rejected = 0;
        foreach ([[100.0, 9.0], [-100.0, 9.0], [45.0, 200.0], [45.0, -200.0], [NAN, 9.0], [45.0, INF]] as [$lat, $lng]) {
            try {
                new LocationData(latitude: $lat, longitude: $lng);
                Assert::fail('coordinate invalide accettate: '.$lat.','.$lng);
            } catch (\InvalidArgumentException) {
                $rejected++;
            }
        }
        Assert::assertSame(6, $rejected);

        Assert::assertSame(90.0, (new LocationData(latitude: 90.0, longitude: 180.0))->latitude);
        Assert::assertSame(-180.0, (new LocationData(latitude: -90.0, longitude: -180.0))->longitude);
    });

    test('fromArray non perde campi e non inventa coordinate', function () {
        // `city`/`country` erano i campi della copia legacy: passarli alla
        // canonica deve fallire nominandoli, non sparire in silenzio (#146).
        $rejected = 0;
        foreach ([
            ['latitude' => 45.0, 'longitude' => 9.0, 'city' => 'Milano'],
            ['latitude' => 'abc', 'longitude' => 9.0],
            ['longitude' => 9.0],
            ['latitude' => 45.0, 'longitude' => 9.0, 'name' => ['Milano']],
        ] as $data) {
            try {
                LocationData::fromArray($data);
                Assert::fail('fromArray ha accettato: '.json_encode($data));
            } catch (\InvalidArgumentException) {
                $rejected++;
            }
        }
        Assert::assertSame(4, $rejected);

        $fromStrings = LocationData::fromArray(['latitude' => '45.4654', 'longitude' => '9.1866']);
        Assert::assertSame(45.4654, $fromStrings->latitude);
    });

    test('nessun percorso Spatie perde campi in silenzio (json, oggetto, payload multipli)', function () {
        // from(array) passa da fromArray() e rifiuta le chiavi extra; gli altri
        // ingressi Spatie (stringa JSON, oggetto, Arrayable, piu' payload)
        // devono rifiutarle uguale: city/email non spariscono in silenzio.
        $rejected = 0;
        foreach ([
            static fn () => LocationData::from('{"latitude":45,"longitude":9,"city":"Milano","email":"a@example.test"}'),
            static fn () => LocationData::from((object) ['latitude' => 45, 'longitude' => 9, 'city' => 'Milano']),
            static fn () => LocationData::from(['latitude' => 45], ['longitude' => 9, 'city' => 'Milano']),
            static fn () => LocationData::from(new class implements Arrayable
            {
                /** @return array<string, mixed> */
                public function toArray(): array
                {
                    return ['latitude' => 45, 'longitude' => 9, 'city' => 'Milano'];
                }
            }),
            // Nome non stringa via JSON: non diventa "123" in silenzio.
            static fn () => LocationData::from('{"latitude":45,"longitude":9,"name":123}'),
            static fn () => LocationData::from((object) ['latitude' => 45, 'longitude' => 9, 'name' => 123]),
        ] as $attempt) {
            try {
                $attempt();
                Assert::fail('percorso Spatie ha accettato campi extra o tipi sbagliati');
            } catch (\InvalidArgumentException) {
                $rejected++;
            }
        }
        Assert::assertSame(6, $rejected);

        // Gli stessi ingressi con le sole chiavi ammesse restano validi.
        Assert::assertSame(45.0, LocationData::from('{"latitude":45,"longitude":9,"name":"Milano"}')->latitude);
        Assert::assertSame('Milano', LocationData::from((object) ['latitude' => 45, 'longitude' => 9, 'name' => 'Milano'])->name);
    });

    test('from(Model) non perde attributi in silenzio (quarto giro #146)', function () {
        // Il ModelNormalizer di Spatie estrae solo le proprieta' della DTO:
        // un modello con city/id/timestamp li perdeva senza dirlo, aggirando
        // prepareForPipeline. La DTO canonica non lo usa: il modello passa
        // da Arrayable e gli attributi extra vengono nominati e rifiutati.
        $model = new class extends Model
        {
            protected $guarded = [];

            public $timestamps = false;
        };
        $model->forceFill(['latitude' => 45, 'longitude' => 9, 'city' => 'Milano']);

        try {
            LocationData::from($model);
            Assert::fail('from(Model) ha perso city in silenzio');
        } catch (\InvalidArgumentException $exception) {
            Assert::assertStringContainsString('city', $exception->getMessage());
        }

        $clean = clone $model;
        $clean->forceFill(['latitude' => 45, 'longitude' => 9, 'name' => 'Milano']);
        $clean->offsetUnset('city');
        Assert::assertSame('Milano', LocationData::from($clean)->name);
    });

    test('nome e indirizzo non trasportano testo non serializzabile (quarto giro #146)', function () {
        // NUL, controlli C0 e UTF-8 invalido in name/address: a valle
        // json_encode fallisce e il DB puo' troncare. La DTO canonica li
        // rifiuta alla costruzione, da qualunque ingresso.
        $rejected = 0;
        foreach (["Mi\0lano", "Milano\x07", "\xC3\x28"] as $name) {
            try {
                new LocationData(latitude: 45.0, longitude: 9.0, name: $name);
                Assert::fail('nome non serializzabile accettato');
            } catch (\InvalidArgumentException) {
                $rejected++;
            }
        }
        Assert::assertSame(3, $rejected);

        // Testo normale con accenti, apostrofi e a capo nell'indirizzo resta valido.
        $data = new LocationData(latitude: 45.0, longitude: 9.0, name: "Città Sant'Angelo", address: "Via Roma 1\n20121 Milano");
        Assert::assertSame("Città Sant'Angelo", $data->name);
    });

    test('controlli C1, bidi e nome multilinea rifiutati (quinto giro #146)', function () {
        // Quarto giro chiudeva C0/NUL/UTF-8 invalido. Restavano: controlli
        // C1 (U+0080-U+009F, validi UTF-8 ma controlli come i C0), override
        // e isolate bidi (U+202A-U+202E, U+2066-U+2069: il nome si legge
        // rovesciato in admin/PDF) e a-capo nel nome, che e' un'etichetta
        // su una riga (log/header injection a valle). L'indirizzo resta
        // multilinea legittimo, i segni direzionali U+200E/U+200F restano.
        $rejected = 0;
        foreach (["Milano\u{0085}", "Milano\u{009F}", "Milano\u{202E}gnp", "Milano\u{2066}x\u{2069}", "Mi\nlano", "Mi\rlano"] as $name) {
            try {
                new LocationData(latitude: 45.0, longitude: 9.0, name: $name);
                Assert::fail('nome con controlli accettato');
            } catch (\InvalidArgumentException) {
                $rejected++;
            }
        }
        Assert::assertSame(6, $rejected);

        $data = new LocationData(latitude: 45.0, longitude: 9.0, name: "Milano\u{200F}", address: "Via Roma 1\n20121 Milano");
        Assert::assertSame("Via Roma 1\n20121 Milano", $data->address);
    });

    test('ModelNormalizer in forma variante non rientra (quinto giro #146)', function () {
        // normalizers() escludeva solo la stringa esatta ModelNormalizer::class:
        // la stessa classe con slash iniziale, minuscola o come istanza in
        // config/data.php rientrava e from(Model) tornava a perdere city.
        $model = new class extends Model
        {
            protected $guarded = [];

            public $timestamps = false;
        };
        $model->forceFill(['latitude' => 45, 'longitude' => 9, 'city' => 'Milano']);

        $original = config('data.normalizers');
        $rejected = 0;
        try {
            foreach ([
                ['\\'.ModelNormalizer::class, ArrayableNormalizer::class],
                [strtolower(ModelNormalizer::class), ArrayableNormalizer::class],
                [new ModelNormalizer, ArrayableNormalizer::class],
            ] as $normalizers) {
                config(['data.normalizers' => $normalizers]);
                // La pipeline Spatie e' cachata per classe: senza reset il
                // test dipenderebbe dall'ordine di esecuzione.
                $pipelines = new \ReflectionProperty(DataConfig::class, 'resolvedDataPipelines');
                $pipelines->setValue(app(DataConfig::class), []);
                Assert::assertSame([ArrayableNormalizer::class], LocationData::normalizers());
                try {
                    LocationData::from($model);
                    Assert::fail('ModelNormalizer variante ha perso city in silenzio');
                } catch (\InvalidArgumentException $exception) {
                    Assert::assertStringContainsString('city', $exception->getMessage());
                    $rejected++;
                }
            }
        } finally {
            config(['data.normalizers' => $original]);
            $pipelines = new \ReflectionProperty(DataConfig::class, 'resolvedDataPipelines');
            $pipelines->setValue(app(DataConfig::class), []);
        }
        Assert::assertSame(3, $rejected);
    });

    test('properties are readonly', function () {
        // L'assegnazione da fuori e' vietata a compile-time (protected set):
        // si verifica il vincolo readonly via reflection, senza forzare un Error.
        $property = new \ReflectionProperty(LocationData::class, 'latitude');

        Assert::assertTrue($property->isReadOnly());
    });
});

describe('LocationData settimo giro QA avversaria (#146)', function () {
    test('il nome non si spezza con separatori di riga Unicode', function (string $name) {
        try {
            new LocationData(45.0, 9.0, $name);
            Assert::fail('separatore di riga Unicode accettato nel nome: '.json_encode($name));
        } catch (\InvalidArgumentException $exception) {
            Assert::assertStringContainsString('name', $exception->getMessage());
        }
    })->with([
        'line separator' => ["Milano\u{2028}Roma"],
        'paragraph separator' => ["Milano\u{2029}Roma"],
    ]);

    test('nome e indirizzo di soli invisibili o spazi sono vuoti travestiti', function (?string $name, ?string $address) {
        try {
            new LocationData(45.0, 9.0, $name, $address);
            Assert::fail('testo senza lettere ne cifre accettato');
        } catch (\InvalidArgumentException $exception) {
            Assert::assertStringContainsString('LocationData', $exception->getMessage());
        }
    })->with([
        'nome zero-width' => ["\u{200B}\u{FEFF}", null],
        'nome soli spazi' => ['   ', null],
        'nome sola punteggiatura' => ['---', null],
        'indirizzo zero-width' => [null, "\u{2060}\u{00AD}"],
        'indirizzo soli spazi' => [null, "  \t "],
    ]);

    test('i caratteri tag invisibili non viaggiano nel nome', function () {
        try {
            new LocationData(45.0, 9.0, "Milano\u{E0062}\u{E007F}");
            Assert::fail('caratteri tag accettati nel nome');
        } catch (\InvalidArgumentException $exception) {
            Assert::assertStringContainsString('name', $exception->getMessage());
        }
    });

    test('un nome vero con ZWJ e un indirizzo multilinea restano validi', function () {
        $data = new LocationData(45.0, 9.0, "Famiglia \u{1F468}\u{200D}\u{1F469}", "Via Roma 1\n20121 Milano");

        Assert::assertStringContainsString('Famiglia', (string) $data->name);
        Assert::assertStringContainsString('20121', (string) $data->address);
    });
});
