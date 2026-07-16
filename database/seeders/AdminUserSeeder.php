<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user if none exists
        if (User::where('profile_type', 'admin')->doesntExist()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@andemia.local',
                'password' => Hash::make('password'),
                'profile_type' => 'admin',
            ]);

            $this->command->info('Admin user created successfully.');
            $this->command->info('Email: admin@andemia.local');
            $this->command->info('Password: password');
            $this->command->warn('Please change the password immediately!');
        } else {
            $this->command->info('Admin user already exists. Skipping creation.');
        }
    }
}
