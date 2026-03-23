<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create the Admin account
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create the IT Support account
        User::create([
            'name' => 'IT Support',
            'email' => 'it@test.com',
            'password' => Hash::make('password'),
            'role' => 'it_staff',
        ]);

        // 3. Create a Regular User account
        User::create([
            'name' => 'Standard User',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}