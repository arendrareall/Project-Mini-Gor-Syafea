<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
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

        $member = User::updateOrCreate(
            ['username' => 'Budi Santoso'],
            [
                'name' => 'Budi Santoso',
                'role' => 'member',
                'email' => 'budi@syafea.test',
                'phone' => '081234567890',
                'password' => Hash::make('member123'),
            ]
        );

        if (Booking::count() === 0) {
            $today = Carbon::today()->format('Y-m-d');

            $samples = [
                [
                    'booking_code' => '#GOR-8821',
                    'user_id' => $member->id,
                    'full_name' => 'Budi Santoso',
                    'phone_number' => '081234567890',
                    'address' => 'Jl. Ketintang Selatan No. 12, Surabaya',
                    'user_type' => 'Member Syafea (Budi Santoso)',
                    'is_member' => true,
                    'booking_date' => $today,
                    'booking_time' => '08:00 - 11:00 (Paket 3 Jam)',
                    'start_minutes' => 480,
                    'end_minutes' => 660,
                    'price' => 40000,
                    'payment_method' => 'qris',
                    'payment_proof_name' => 'bukti_qris_budi.jpg',
                    'status' => 'Pending Verifikasi',
                    'verified_by' => null,
                    'verified_at' => null,
                ],
                [
                    'booking_code' => '#GOR-5432',
                    'user_id' => null,
                    'full_name' => 'Ahmad Dani',
                    'phone_number' => '081298765432',
                    'address' => 'Jl. Ahmad Yani No. 88, Surabaya',
                    'user_type' => 'Tamu (Regular)',
                    'is_member' => false,
                    'booking_date' => $today,
                    'booking_time' => '13:00 - 16:00 (Paket 3 Jam)',
                    'start_minutes' => 780,
                    'end_minutes' => 960,
                    'price' => 50000,
                    'payment_method' => 'bca',
                    'payment_proof_name' => 'transfer_bca_ahmad.jpg',
                    'status' => 'Pending Verifikasi',
                    'verified_by' => null,
                    'verified_at' => null,
                ],
                [
                    'booking_code' => '#GOR-1011',
                    'user_id' => $member->id,
                    'full_name' => 'Budi Santoso',
                    'phone_number' => '081234567890',
                    'address' => 'Jl. Ketintang Selatan No. 12, Surabaya',
                    'user_type' => 'Member Syafea (Budi Santoso)',
                    'is_member' => true,
                    'booking_date' => '2026-05-06',
                    'booking_time' => '08:00 - 11:00 (Paket 3 Jam)',
                    'start_minutes' => 480,
                    'end_minutes' => 660,
                    'price' => 40000,
                    'payment_method' => 'qris',
                    'payment_proof_name' => 'qris_mei_06.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-05-06 07:45:00',
                ],
                [
                    'booking_code' => '#GOR-1022',
                    'user_id' => null,
                    'full_name' => 'Tim PB Djarum Muda',
                    'phone_number' => '081355667788',
                    'address' => 'Surabaya Timur',
                    'user_type' => 'Member Syafea (Tim PB Djarum Muda)',
                    'is_member' => true,
                    'booking_date' => '2026-05-14',
                    'booking_time' => '16:00 - 19:00 (Paket 3 Jam)',
                    'start_minutes' => 960,
                    'end_minutes' => 1140,
                    'price' => 40000,
                    'payment_method' => 'bca',
                    'payment_proof_name' => 'bca_mei_14.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-05-14 15:20:00',
                ],
                [
                    'booking_code' => '#GOR-1033',
                    'user_id' => null,
                    'full_name' => 'Komunitas Voli Rungkut',
                    'phone_number' => '085611223344',
                    'address' => 'Rungkut Industri, Surabaya',
                    'user_type' => 'Tamu (Regular)',
                    'is_member' => false,
                    'booking_date' => '2026-05-25',
                    'booking_time' => '19:00 - 22:00 (Paket 3 Jam)',
                    'start_minutes' => 1140,
                    'end_minutes' => 1320,
                    'price' => 50000,
                    'payment_method' => 'qris',
                    'payment_proof_name' => 'qris_mei_25.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-05-25 18:10:00',
                ],
                [
                    'booking_code' => '#GOR-1044',
                    'user_id' => null,
                    'full_name' => 'Ahmad Dani',
                    'phone_number' => '081298765432',
                    'address' => 'Jl. Ahmad Yani No. 88, Surabaya',
                    'user_type' => 'Tamu (Regular)',
                    'is_member' => false,
                    'booking_date' => '2026-06-01',
                    'booking_time' => '13:00 - 16:00 (Paket 3 Jam)',
                    'start_minutes' => 780,
                    'end_minutes' => 960,
                    'price' => 50000,
                    'payment_method' => 'bca',
                    'payment_proof_name' => 'bca_jun_01.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-06-01 12:30:00',
                ],
                [
                    'booking_code' => '#GOR-1055',
                    'user_id' => null,
                    'full_name' => 'Ariel Arendra',
                    'phone_number' => '081200000001',
                    'address' => 'Surabaya',
                    'user_type' => 'Member Syafea (Ariel Arendra)',
                    'is_member' => true,
                    'booking_date' => '2026-06-06',
                    'booking_time' => '08:00 - 10:00 (2 Jam)',
                    'start_minutes' => 480,
                    'end_minutes' => 600,
                    'price' => 28000,
                    'payment_method' => 'qris',
                    'payment_proof_name' => 'qris_jun_06.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-06-06 07:30:00',
                ],
                [
                    'booking_code' => '#GOR-1066',
                    'user_id' => null,
                    'full_name' => 'Fajar Alfian & Rekan',
                    'phone_number' => '081344556677',
                    'address' => 'Wonokromo, Surabaya',
                    'user_type' => 'Member Syafea (Fajar Alfian & Rekan)',
                    'is_member' => true,
                    'booking_date' => '2026-06-18',
                    'booking_time' => '16:00 - 19:00 (Paket 3 Jam)',
                    'start_minutes' => 960,
                    'end_minutes' => 1140,
                    'price' => 40000,
                    'payment_method' => 'mandiri',
                    'payment_proof_name' => 'mandiri_jun_18.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-06-18 15:00:00',
                ],
                [
                    'booking_code' => '#GOR-1077',
                    'user_id' => null,
                    'full_name' => 'PB Tangkas Syafea',
                    'phone_number' => '082133445566',
                    'address' => 'Gayungan, Surabaya',
                    'user_type' => 'Member Syafea (PB Tangkas Syafea)',
                    'is_member' => true,
                    'booking_date' => '2026-07-10',
                    'booking_time' => '19:00 - 20:00 (1 Jam)',
                    'start_minutes' => 1140,
                    'end_minutes' => 1200,
                    'price' => 15000,
                    'payment_method' => 'qris',
                    'payment_proof_name' => 'qris_jul_10.jpg',
                    'status' => 'Aktif / Terverifikasi',
                    'verified_by' => $admin->name,
                    'verified_at' => '2026-07-10 18:45:00',
                ],
            ];

            foreach ($samples as $row) {
                Booking::create($row);
            }
        }
    }
}
