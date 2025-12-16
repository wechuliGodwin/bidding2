<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Adjust email/password as needed
        $email = 'admin@kijabehospital.org';

        // Create or update an admin user
        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@2025!'), // CHANGE THIS IN REAL USE
            ]
        );
    }
}