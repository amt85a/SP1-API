<?php

namespace Database\Seeders;

use App\Models\Control;
use Database\Factories\ControlFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ControlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Control::factory()->count(100)->create();
    }
}
