<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed default authentication accounts (tanpa data dummy transaksi booking).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin_syafea'],
            [
                'name' => 'Ariel Arendra',
                'role' => 'admin',
                'email' => 'admin@syafea.test',
                'phone' => '081200000001',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'pemilik_syafea'],
            [
                'name' => 'Pemilik GOR Syafea',
                'role' => 'owner',
                'email' => 'owner@syafea.test',
                'phone' => '081200000002',
                'password' => Hash::make('owner123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'Budi Santoso'],
            [
                'name' => 'Budi Santoso',
                'role' => 'member',
                'email' => 'budi@syafea.test',
                'phone' => '081234567890',
                'password' => Hash::make('member123'),
            ]
        );
    }
}
