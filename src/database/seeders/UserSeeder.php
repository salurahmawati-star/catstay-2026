<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        $admin->assignRole('super_admin');

        // Customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@catstay.com'],
            [
                'name' => 'Customer',
                'password' => Hash::make('password'),
            ]
        );

        $customer->assignRole('customer');
    }
}