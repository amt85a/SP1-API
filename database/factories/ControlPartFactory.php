<?php

namespace Database\Factories;

use App\Models\Control;
use App\Models\Part;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ControlPart>
 */
class ControlPartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'control_id' => fake()->numberBetween(1,Control::count()),
            'part_id' => fake()->numberBetween(1,Part::count()),
        ];
    }
}
