<?php

namespace Database\Factories;

use App\Models\Modele;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isUsable = [true, false];
        $countModel = Modele::count();
        return [
            "licensePlate" => fake()->postcode(),
            "isUsable" => $isUsable[rand(0,1)],
            "model_id" => rand(1,$countModel),
        ];
    }
}
