<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Couriers
        User::create([
            'name'     => 'Courier One',
            'email'    => 'courier1@example.com',
            'password' => Hash::make('password'),
            'role'     => 'courier',
        ]);

        User::create([
            'name'     => 'Courier Two',
            'email'    => 'courier2@example.com',
            'password' => Hash::make('password'),
            'role'     => 'courier',
        ]);
    }
}
