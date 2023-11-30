<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'firstName' => 'usersio',
            'lastName' => 'sio',
            'email' => 'usersio@test.fr',
            'password' => '$2y$10$QxKpohJpJpXD7f9RyJG3zu5Juvjor8JrGx0t5Ig971SexpYLNP8Fq',
            'typeUsers_id' => 2,
            'street' => null,
            'postalCode' => null,
            'city' => null,
            'phoneNumber' => null,
            'licenceNumber' => null,
        ]);
        User::factory()->count(10)->create();
    }
}
