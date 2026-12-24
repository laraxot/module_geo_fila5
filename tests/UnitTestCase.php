<?php

declare(strict_types=1);

namespace Modules\Geo\Tests;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Mockery\CompositeExpectation;
use Mockery\Expectation;
use Modules\Geo\Providers\GeoServiceProvider;
use Modules\Xot\Providers\XotServiceProvider;
use Modules\Xot\Tests\CreatesApplication;
use PHPUnit\Framework\Assert;

/**
 * Lightweight TestCase for pure unit tests in the Geo module.
 * No database connections — uses SQLite in-memory from phpunit.xml env.
 */
abstract class UnitTestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders(Application $app): array
    {
        return [
            XotServiceProvider::class,
            GeoServiceProvider::class,
        ];
    }

    /**
     * L'unica Expectation dietro shouldReceive(): Mockery 1.6 restituisce una CompositeExpectation che inoltra
     * once()/with()/andReturn() via __call ed e' opaca per PHPStan. Prima era una funzione in tests/Pest.php, che
     * Pest non carica per i moduli (legge solo laravel/tests/Pest.php): i test che la usavano davano «undefined function».
     */
    public static function expectation(object $expectation): Expectation
    {
        if ($expectation instanceof CompositeExpectation) {
            /** @var array<int, Expectation> $expectations */
            $expectations = (fn (): array => $this->_expectations)->call($expectation);
            Assert::assertCount(1, $expectations, 'expectation() supporta un solo metodo atteso');
            $expectation = reset($expectations);
        }

        Assert::assertInstanceOf(Expectation::class, $expectation);

        return $expectation;
    }
}
