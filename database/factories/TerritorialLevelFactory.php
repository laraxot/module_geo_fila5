<?php

declare(strict_types=1);

namespace Modules\Geo\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geo\Models\TerritorialLevel;

/**
 * TerritorialLevel Factory.
 *
 * @extends Factory<TerritorialLevel>
 */
class TerritorialLevelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<TerritorialLevel>
     */
    protected $model = TerritorialLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = 'A'.$this->faker->numberBetween(1, 99);

        return [
            'type' => 'ato',
            'code' => $code,
            'name' => 'Ambito '.$code,
            'valid_from' => '2020-01-01',
            'valid_to' => null,
        ];
    }
}
