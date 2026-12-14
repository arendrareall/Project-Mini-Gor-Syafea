<?php

namespace Tests\Feature;

use App\Models\Booking;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MiniGorBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function fakePngUpload(string $name = 'bukti.png'): UploadedFile
    {
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        return UploadedFile::fake()->createWithContent($name, $tinyPng);
    }

    public function test_home_and_history_endpoints_load_from_database(): void
    {
        $this->get('/')->assertOk()->assertSee('MINI GOR SYAFEA');

        $this->getJson('/riwayat')
            ->assertOk()
            ->assertJsonStructure(['member_name', 'history']);
    }

    public function test_guest_cannot_book_more_than_7_days_ahead_but_member_can(): void
    {
        $farDate = Carbon::today()->addDays(10)->format('Y-m-d');

        // Guest blocked > 7 days
        $this->get("/pemesanan?date={$farDate}&time=" . urlencode('08:00 - 11:00 (Paket 3 Jam)'))
            ->assertRedirect('/');

        // Member wrong password rejected
        $this->postJson('/login/member', [
            'identity' => 'Budi Santoso',
            'password' => 'salah123',
        ])->assertStatus(422);

        // Member correct password succeeds
        $this->postJson('/login/member', [
            'identity' => 'Budi Santoso',
            'password' => 'member123',
        ])->assertOk()->assertJson(['member_name' => 'Budi Santoso']);

        // Member allowed > 7 days & sees member price (Rp 40.000)
        $this->get("/pemesanan?date={$farDate}&time=" . urlencode('08:00 - 11:00 (Paket 3 Jam)'))
            ->assertOk()
            ->assertSee('Rp 40.000');

        // Member logout requires password
        $this->postJson('/logout/member', ['password' => 'wrong'])->assertStatus(422);
        $this->postJson('/logout/member', ['password' => 'member123'])->assertOk();
    }

    public function test_member_can_register_login_and_logout_with_custom_password(): void
    {
        // Unregistered login is rejected
        $this->postJson('/login/member', [
            'identity' => 'Member Baru',
            'password' => 'member123',
        ])->assertStatus(422);

        // Register new member with custom password
        $this->postJson('/register/member', [
            'name' => 'Shabrina Putri',
            'phone' => '081999888777',
            'email' => 'shabrina@syafea.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertCreated()->assertJson(['member_name' => 'Shabrina Putri']);

        // Duplicate email rejected
        $this->postJson('/register/member', [
            'name' => 'Shabrina Duplicate',
            'phone' => '081999888111',
            'email' => 'shabrina@syafea.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertStatus(422);

        // Logout requires custom password
        $this->postJson('/logout/member', ['password' => 'member123'])->assertStatus(422);
        $this->postJson('/logout/member', ['password' => 'rahasia123'])->assertOk();

        // Login with phone/email + custom password succeeds
        $this->postJson('/login/member', [
            'identity' => '081999888777',
            'password' => 'rahasia123',
        ])->assertOk()->assertJson(['member_name' => 'Shabrina Putri']);
    }

    public function test_booking_requires_proof_prevents_time_overlap_and_admin_workflow(): void
    {
        Storage::fake('public');
        $targetDate = Carbon::today()->addDays(2)->format('Y-m-d');

        // Login member
        $this->postJson('/login/member', [
            'identity' => 'Budi Santoso',
            'password' => 'member123',
        ])->assertOk();

        // Missing payment_proof fails validation
        $this->postJson('/pemesanan', [
            'booking_date' => $targetDate,
            'booking_time' => '08:00 - 11:00 (Paket 3 Jam)',
            'full_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address' => 'Surabaya',
            'payment_method' => 'qris',
        ])->assertStatus(422);

        // Valid booking stores in DB with Pending Verifikasi (even for member)
        $res = $this->postJson('/pemesanan', [
            'booking_date' => $targetDate,
            'booking_time' => '08:00 - 11:00 (Paket 3 Jam)',
            'full_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address' => 'Surabaya',
            'payment_method' => 'qris',
            'payment_proof' => $this->fakePngUpload('bukti_budi.png'),
        ]);

        $res->assertOk()->assertJsonPath('booking.status', 'Pending Verifikasi');
        $bookingId = $res->json('booking.id');
        $booking = Booking::findOrFail($bookingId);
        $this->assertEquals(40000, $booking->price);
        $this->assertTrue($booking->is_member);
        Storage::disk('public')->assertExists($booking->payment_proof_path);

        // Overlapping 1-hour slot (09:00 - 10:00) on the same date is blocked
        $this->postJson('/pemesanan', [
            'booking_date' => $targetDate,
            'booking_time' => '09:00 - 10:00 (Per Jam)',
            'full_name' => 'Tester',
            'phone_number' => '08111111111',
            'address' => 'Surabaya',
            'payment_method' => 'bca',
            'payment_proof' => $this->fakePngUpload('bukti2.png'),
        ])->assertStatus(422);

        // Unauthenticated admin cannot access orders, proof, verify, or receipt
        $this->getJson('/admin/orders')->assertStatus(401);
        $this->postJson("/admin/verify/{$bookingId}", ['status' => 'Terverifikasi'])->assertStatus(401);
        $this->get("/admin/bukti/{$bookingId}")->assertStatus(403);

        // Admin login with locked staff_name
        $this->postJson('/admin/login', [
            'staff_name' => 'Nusai Admin',
            'username' => 'admin_syafea',
            'password' => 'admin123',
        ])->assertOk();

        // Pending booking cannot print official receipt yet
        $this->get("/admin/nota/{$bookingId}")->assertStatus(403);

        // Admin can view uploaded proof
        $this->get("/admin/bukti/{$bookingId}")->assertOk();

        // Admin verifies booking -> verified_by locks to Nusai Admin
        $this->postJson("/admin/verify/{$bookingId}", ['status' => 'Terverifikasi'])
            ->assertOk();
        $booking->refresh();
        $this->assertEquals('Aktif / Terverifikasi', $booking->status);
        $this->assertEquals('Nusai Admin', $booking->verified_by);

        // Verified booking can print receipt showing Nusai Admin
        $this->get("/admin/nota/{$bookingId}")
            ->assertOk()
            ->assertSee('Nusai Admin');

        // Admin logout requires password
        $this->postJson('/admin/logout', ['password' => 'salah'])->assertStatus(422);
        $this->postJson('/admin/logout', ['password' => 'admin123'])->assertOk();
    }

    public function test_owner_login_report_date_filter_and_logout(): void
    {
        $this->getJson('/owner/report')->assertStatus(401);

        $this->postJson('/owner/login', [
            'username' => 'pemilik_syafea',
            'password' => 'salah',
        ])->assertStatus(422);

        $this->postJson('/owner/login', [
            'username' => 'pemilik_syafea',
            'password' => 'owner123',
        ])->assertOk();

        // Buat 2 transaksi di dalam rentang Mei-Juni dan 1 di luar rentang untuk menguji filter
        Booking::create([
            'booking_code' => '#GOR-9001',
            'full_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'user_type' => 'Member Syafea (Budi Santoso)',
            'is_member' => true,
            'booking_date' => '2026-05-06',
            'booking_time' => '08:00 - 11:00 (Paket 3 Jam)',
            'start_minutes' => 480,
            'end_minutes' => 660,
            'price' => 40000,
            'payment_method' => 'qris',
            'status' => 'Aktif / Terverifikasi',
            'verified_by' => 'Ariel Arendra',
        ]);

        Booking::create([
            'booking_code' => '#GOR-9002',
            'full_name' => 'Ahmad Dani',
            'phone_number' => '081298765432',
            'user_type' => 'Tamu (Regular)',
            'is_member' => false,
            'booking_date' => '2026-06-06',
            'booking_time' => '13:00 - 16:00 (Paket 3 Jam)',
            'start_minutes' => 780,
            'end_minutes' => 960,
            'price' => 50000,
            'payment_method' => 'bca',
            'status' => 'Aktif / Terverifikasi',
            'verified_by' => 'Ariel Arendra',
        ]);

        Booking::create([
            'booking_code' => '#GOR-9003',
            'full_name' => 'Di Luar Rentang',
            'phone_number' => '081200000000',
            'user_type' => 'Tamu (Regular)',
            'is_member' => false,
            'booking_date' => '2026-07-10',
            'booking_time' => '08:00 - 09:00 (Per Jam)',
            'start_minutes' => 480,
            'end_minutes' => 540,
            'price' => 20000,
            'payment_method' => 'qris',
            'status' => 'Aktif / Terverifikasi',
            'verified_by' => 'Ariel Arendra',
        ]);

        $report = $this->getJson('/owner/report?start_date=2026-05-06&end_date=2026-06-06');
        $report->assertOk();
        $this->assertEquals(2, $report->json('total_transactions'));
        $this->assertEquals(90000, $report->json('total_revenue'));

        $this->postJson('/owner/logout', ['password' => 'salah'])->assertStatus(422);
        $this->postJson('/owner/logout', ['password' => 'owner123'])->assertOk();
    }
}
