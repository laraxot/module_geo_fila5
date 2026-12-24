<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

/**
 * Un intervallo di validita' fra due date `Y-m-d`, estremi compresi: `valid_to` e' l'ULTIMO giorno in cui
 * la riga vale, `null` vuol dire «fino a nuovo ordine» (laraxot/module_quaeris_fila5#145).
 *
 * Le date sono stringhe e non oggetti: nel database sono colonne `date` e il confronto fra stringhe `Y-m-d`
 * e' quello cronologico. La validita' si valuta SOLO qui, in PHP, non anche in SQL: i perimetri sono poche
 * migliaia di righe e una sola definizione di «valida alla data» e' piu' difendibile di due che divergono.
 */
final readonly class ValidityPeriod
{
    public function __construct(
        public string $validFrom,
        public ?string $validTo = null,
    ) {
        self::assertDate($validFrom);
        if ($validTo !== null) {
            self::assertDate($validTo);
            if ($validTo < $validFrom) {
                throw new \InvalidArgumentException("valid_to ({$validTo}) precede valid_from ({$validFrom}).");
            }
        }
    }

    /** La riga vale alla data (estremi compresi). */
    public function contains(string $date): bool
    {
        self::assertDate($date);

        return $this->validFrom <= $date && ($this->validTo === null || $date <= $this->validTo);
    }

    /** I due intervalli hanno almeno un giorno in comune. */
    public function overlaps(self $other): bool
    {
        $thisEndsBeforeOtherStarts = $this->validTo !== null && $this->validTo < $other->validFrom;
        $otherEndsBeforeThisStarts = $other->validTo !== null && $other->validTo < $this->validFrom;

        return ! $thisEndsBeforeOtherStarts && ! $otherEndsBeforeThisStarts;
    }

    /** L'intervallo `$inner` sta tutto dentro questo. */
    public function covers(self $inner): bool
    {
        if ($inner->validFrom < $this->validFrom) {
            return false;
        }

        if ($this->validTo === null) {
            return true;
        }

        return $inner->validTo !== null && $inner->validTo <= $this->validTo;
    }

    public static function isDate(string $value): bool
    {
        // `!` azzera l'ora; una data che trabocca (`2024-02-30` diventa `2024-03-01`) non rifa' la stessa stringa.
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private static function assertDate(string $value): void
    {
        if (! self::isDate($value)) {
            throw new \InvalidArgumentException("Data non valida (atteso Y-m-d): {$value}");
        }
    }
}
