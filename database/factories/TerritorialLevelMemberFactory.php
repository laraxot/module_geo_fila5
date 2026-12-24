<?php

declare(strict_types=1);

namespace Modules\Geo\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;

/**
 * TerritorialLevelMember Factory.
 *
 * @extends Factory<TerritorialLevelMember>
 */
class TerritorialLevelMemberFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<TerritorialLevelMember>
     */
    protected $model = TerritorialLevelMember::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'territorial_level_id' => TerritorialLevel::factory(),
            'comune_code' => str_pad((string) $this->faker->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'valid_from' => '2020-01-01',
            'valid_to' => null,
        ];
    }
}
