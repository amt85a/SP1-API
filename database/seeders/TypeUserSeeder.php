<?php

namespace Database\Seeders;

use App\Models\TypeUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Nette\Utils\Type;


class TypeUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $type = ['user', 'admin', 'driver', 'customer'];
        foreach ($type as $item) {
            TypeUser::create([
                "label" => $item,
            ]);

        }

    }
}
