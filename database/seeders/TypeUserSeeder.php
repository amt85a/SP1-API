<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class TypeUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\TypeUser::factory()->create([
            'label' => 'admin',
        ]);
        \App\Models\TypeUser::factory()->create([
            'label' => 'cutomer',
        ]);
        \App\Models\TypeUser::factory()->create([
            'label' => 'driver',
        ]);
    }
}
