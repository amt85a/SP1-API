<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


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
            'password' => Hash::make('password'),
            'typeUsers_id' => 2,
            'street' => null,
            'postalCode' => null,
            'city' => null,
            'phoneNumber' => null,
            'licenceNumber' => null,
        ]);
        User::factory()->count(150)->create();
    }
}
