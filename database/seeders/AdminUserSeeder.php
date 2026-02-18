<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Check if admin already exists
        $admin = User::where('email', 'admin@infinityloop.com')->first();
        
        if (!$admin) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@infinityloop.com',
                'password' => Hash::make('Admin@123456'),
                'email_verified_at' => now()
            ]);
            
            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@infinityloop.com');
            $this->command->info('Password: Admin@123456');
        } else {
            $this->command->info('Admin user already exists!');
        }
    }
}
