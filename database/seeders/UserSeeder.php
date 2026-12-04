<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
         // Admin User
        User::updateOrCreate(
            ['email' => 'yogeshkumar0798@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Yogesh@123'),
                'email_verified_at' => now(),
                'role' => 'admin',
            ]
        );

        // Normal User
        User::updateOrCreate(
            ['email' => 'y.kumar@wisetrack.in'],
            [
                'name' => 'Test User',
                'password' => Hash::make('July@1234'),
                'email_verified_at' => now(),
                'role' => 'user',
            ]
        );
    }
}
