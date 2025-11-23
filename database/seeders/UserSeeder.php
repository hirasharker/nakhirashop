<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'hira_nak@yahoo.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Seller
        User::create([
            'name' => 'Demo Seller',
            'email' => 'seller@example.com',
            'password' => Hash::make('123456'),
            'role' => 'seller',
        ]);

        // Courier
        User::create([
            'name' => 'Demo Courier',
            'email' => 'courier@example.com',
            'password' => Hash::make('123456'),
            'role' => 'courier',
        ]);

        // Customer
        User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('123456'),
            'role' => 'customer',
        ]);

        // Additional random customers
        User::factory()->count(5)->create();
    }
}
