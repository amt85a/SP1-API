<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = ["à préparer","prêt à partir", "contrôlé au départ", "contrôlé à l'arrivée","contrôlé au retrait","contrôlé à la restitution"];
        foreach ($status as $st) {
            Status::create([
                "name" => $st,
            ]);
        }

    }
}
