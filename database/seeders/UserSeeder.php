<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'usersio',
            'email' => 'usersio@test.fr',
            'password' => '$2y$10$QxKpohJpJpXD7f9RyJG3zu5Juvjor8JrGx0t5Ig971SexpYLNP8Fq',
            'typeUsers_id' => 1,
            'street' => null,
            'postalCode' => null,
            'city' => null,
            'phoneNumber' => null,
        ]);
    }
}
