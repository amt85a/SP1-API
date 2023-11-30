<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agency_id' => fake()->numberBetween(1,Agency::count()),
            'carModel_id' => fake()->numberBetween(1,CarModel::count()),
        ];
    }
}
