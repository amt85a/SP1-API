<?php

namespace Database\Seeders;

use App\Models\Modele;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Modele::factory()->count(5)->create();
    }
}
