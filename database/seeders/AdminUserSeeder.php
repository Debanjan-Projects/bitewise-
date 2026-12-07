<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bitewise.com'],
            [
                'name' => 'BiteWise Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pp@gmail.com'],
            [
                'name' => 'Pritha Samanta',
                'password' => Hash::make('password123'),
                'role' => 'contributor',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sathi@gmail.com'],
            [
                'name' => 'Sathi Samanta',
                'password' => Hash::make('password123'),
                'role' => 'seeker',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peter@gmail.com'],
            [
                'name' => 'Peter',
                'password' => Hash::make('password123'),
                'role' => 'contributor',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );
    }
}
