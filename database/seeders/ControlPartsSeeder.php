<?php

namespace Database\Seeders;

use App\Models\Control;
use App\Models\ControlPart;
use Database\Factories\ControlPartFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ControlPartsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i=1; $i<=Control::count(); $i++) {
            ControlPart::create([
                'control_id' => $i,
                'part_id' => Control::count() - $i+1,
            ]);
        }
    }
}
