<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed default authentication accounts and standard court slots.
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

        $defaultSlots = [
            ['08:00', '11:00', 3, '08:00 - 11:00 (Paket 3 Jam)'],
            ['13:00', '16:00', 3, '13:00 - 16:00 (Paket 3 Jam)'],
            ['16:00', '19:00', 3, '16:00 - 19:00 (Paket 3 Jam)'],
            ['19:00', '22:00', 3, '19:00 - 22:00 (Paket 3 Jam)'],
            ['08:00', '09:00', 1, '08:00 - 09:00 (Per Jam)'],
            ['09:00', '10:00', 1, '09:00 - 10:00 (Per Jam)'],
        ];

        foreach ($defaultSlots as [$start, $end, $dur, $label]) {
            Schedule::updateOrCreate(
                ['slot_label' => $label],
                [
                    'court_name' => 'Lapangan Utama Mini GOR Syafea',
                    'start_time' => $start,
                    'end_time' => $end,
                    'duration_hours' => $dur,
                    'is_active' => true,
                ]
            );
        }
    }
}
