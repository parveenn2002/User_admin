<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing admins (optional)
        // Admin::truncate();

        $admins = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('password123'),
                'admin_type' => 'super_admin',
                'phone' => '1234567890',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin One',
                'email' => 'admin1@example.com',
                'password' => Hash::make('password123'),
                'admin_type' => 'admin',
                'phone' => '0987654321',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin Two',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password123'),
                'admin_type' => 'manager',
                'phone' => '1122334455',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($admins as $admin) {
            Admin::create($admin);
        }

        $this->command->info('3 Admin accounts created successfully!');
        $this->command->info('Email: superadmin@example.com, Password: password123');
        $this->command->info('Email: admin1@example.com, Password: password123');
        $this->command->info('Email: admin2@example.com, Password: password123');
    }
}