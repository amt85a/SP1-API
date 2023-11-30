<?php

namespace Database\Seeders;

use App\Models\Damage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DamageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = ["Rayure Superficielle", "Rayure Profonde", "Enfoncement/Choc"];
        foreach ($name as $item) {
            Damage::create([
                "name" => $item,
            ]);
        }
    }
}
