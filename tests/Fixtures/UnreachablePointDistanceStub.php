<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Fixtures;

use Modules\Geo\Contracts\CalculateDistanceActionContract;
use Modules\Geo\Datas\LocationData;

/**
 * Risponde come Google quando un punto non e' raggiungibile: `ZERO_RESULTS` e distanza 0.
 *
 * @internal
 */
final class UnreachablePointDistanceStub implements CalculateDistanceActionContract
{
    public function __construct(
        private LocationData $unreachable,
    ) {
    }

    public function execute(LocationData $origin, LocationData $destination): array
    {
        $noRoute = $origin === $this->unreachable || $destination === $this->unreachable;

        return [
            'distance' => ['text' => '', 'value' => $noRoute ? 0 : 1500],
            'duration' => ['text' => '', 'value' => 0],
            'status' => $noRoute ? 'ZERO_RESULTS' : 'OK',
        ];
    }

    public function formatDistance(int $meters): string
    {
        return $meters.' m';
    }
}
