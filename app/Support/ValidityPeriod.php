<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Intervallo di date inclusivo; un estremo finale nullo indica validita' aperta.
 */
final readonly class ValidityPeriod
{
    public function __construct(
        private string $validFrom,
        private ?string $validTo,
    ) {
        if (! self::isDate($this->validFrom)) {
            throw new InvalidArgumentException('La data iniziale deve avere formato Y-m-d ed essere valida.');
        }

        if ($this->validTo !== null && ! self::isDate($this->validTo)) {
            throw new InvalidArgumentException('La data finale deve avere formato Y-m-d ed essere valida.');
        }

        if ($this->validTo !== null && $this->validTo < $this->validFrom) {
            throw new InvalidArgumentException('La data finale non puo\' precedere quella iniziale.');
        }
    }

    public function contains(string $date): bool
    {
        if (! self::isDate($date)) {
            throw new InvalidArgumentException('La data di riferimento deve avere formato Y-m-d ed essere valida.');
        }

        return $date >= $this->validFrom
            && ($this->validTo === null || $date <= $this->validTo);
    }

    public static function isDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        return $parsed !== false
            && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $parsed->format('Y-m-d') === $date;
    }
}
