<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Car;
use App\Models\Path;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userCount = User::count();
        $carCount = Car::count();
        $statusCount = Status::count();
        $pathCount = Path::count();
        $agencyCount = Agency::count();

        return [
            "beginDate" => fake()->date(),
            "endingDate" => fake()->date(),
            "user_id" => fake()->numberBetween(1,$userCount),
            "car_id" => fake()->numberBetween(1,$carCount),
            "status_id" => fake()->numberBetween(1,$statusCount),
            "path_id" => fake()->numberBetween(1,$pathCount),
            "beginAgency_id" => fake()->numberBetween(1,$agencyCount),
            "endAgency_id" => fake()->numberBetween(1,$agencyCount),
        ];
    }
}
