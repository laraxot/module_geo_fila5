<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Map;

use Spatie\QueueableAction\QueueableAction;

/**
 * Statistiche dei marker visibili sulla mappa.
 *
 * Sostituisce MapService::getMapStats().
 */
final class GetMapStatsAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $filters
     * @return array{total: int, categories: int}
     */
    public function execute(array $filters = []): array
    {
        $markers = app(GetMapMarkersAction::class)->execute($filters);
        $categories = [];
        foreach ($markers as $marker) {
            $category = $marker['category'] ?? null;
            if (is_string($category) && $category !== '') {
                $categories[$category] = true;
            }
        }

        return ['total' => count($markers), 'categories' => count($categories)];
    }
}
