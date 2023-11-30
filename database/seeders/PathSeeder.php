<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Path;

class PathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = ['aller simple', 'aller retour'];
        foreach ($path as $p) {
            Path::create([
                "type" => $p,
            ]);

        }
    }
}
