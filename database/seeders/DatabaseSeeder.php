<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Status;
use Database\Factories\ControlPartFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TypeUserSeeder::class,
            StatusSeeder::class,
            UserSeeder::class,
            PathSeeder::class,
            AgencySeeder::class,
            CarModelSeeder::class,
            CarSeeder::class,
            BookingSeeder::class,
            ControlSeeder::class,
            DamageSeeder::class,
            PartSeeder::class,
            ContractSeeder::class,
            ControlPartsSeeder::class,
        ]);
        //\App\Models\TypeUser::factory(10)->create();
        //\App\Models\User::factory(10)->create();
    }
}
