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
        // Admin Users
        User::updateOrCreate(
            ['email' => 'admin@pos.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@pos.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ]
        );

        // Cashier Users
        User::updateOrCreate(
            ['email' => 'kasir@pos.com'],
            [
                'name' => 'Kasir 1',
                'password' => Hash::make('password'),
                'role' => 'cashier',
            ]
        );

        // Leader Kasir (contoh)
        User::updateOrCreate(
            ['email' => 'leader@pos.com'],
            [
                'name' => 'Leader Kasir',
                'password' => Hash::make('password'),
                'role' => 'leader_cashier',
            ]
        );

        // Manajer (contoh)
        User::updateOrCreate(
            ['email' => 'manager@pos.com'],
            [
                'name' => 'Manajer',
                'password' => Hash::make('password'),
                'role' => 'manager',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir2@pos.com'],
            [
                'name' => 'Kasir 2',
                'password' => Hash::make('password'),
                'role' => 'cashier',
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@pos.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'cashier',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti@pos.com'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('password'),
                'role' => 'cashier',
            ]
        );

        // User Khusus untuk Anda
        User::updateOrCreate(
            ['email' => 'owner@pos.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ]
        );
    }
}
