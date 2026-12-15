<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin verifikasi pesanan, kelola jadwal, penyewa, & rekap.
     * Data hanya dikirim ke client jika sesi Admin sudah login.
     */
    public function index(Request $request)
    {
        $isLoggedIn = $request->session()->has('admin_id');
        $staffName = $request->session()->get('admin_staff_name', 'Ariel Arendra');

        return view('admin.dashboard', [
            'isAdminLoggedIn' => $isLoggedIn,
            'adminStaffName' => $staffName,
            'initialOrders' => $isLoggedIn ? $this->getPrioritizedOrders() : [],
            'initialSchedules' => $isLoggedIn ? $this->getSchedulesPayload() : [],
            'initialMembers' => $isLoggedIn ? $this->getMembersPayload() : [],
        ]);
    }

    /**
     * Endpoint JSON daftar pesanan terurut prioritas Member Pending di paling atas.
     */
    public function orders(Request $request): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'staff_name' => $request->session()->get('admin_staff_name', 'Ariel Arendra'),
            'orders' => $this->getPrioritizedOrders(),
        ]);
    }

    /**
     * Verifikasi (ACC) atau tolak pesanan sewa lapangan (Fitur 3.2).
     */
    public function verify(Request $request, Booking $booking): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir. Silakan login ulang.'], 401);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Terverifikasi,Ditolak'],
        ]);

        $adminName = $request->session()->get('admin_staff_name', 'Ariel Arendra');
        $decision = $validated['status'];

        $booking->status = $decision === 'Terverifikasi' ? 'Aktif / Terverifikasi' : 'Ditolak Admin';
        $booking->verified_by = $decision === 'Terverifikasi' ? $adminName : "{$adminName} (Ditolak)";
        $booking->verified_at = now();
        $booking->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Status pesanan {$booking->booking_code} berhasil diperbarui: {$decision}\nPenanggung Jawab: {$adminName}",
                'orders' => $this->getPrioritizedOrders(),
            ]);
        }

        return back()->with('success', "Pesanan {$booking->booking_code} berhasil diubah statusnya menjadi {$booking->status}.");
    }

    /**
     * Ubah data pemesanan oleh Admin (Fitur 2.5) dengan cek bentrok jadwal.
     */
    public function updateBooking(Request $request, Booking $booking): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }

        if ($booking->status === 'Ditolak Admin') {
            return response()->json([
                'message' => 'Pesanan yang sudah ditolak admin tidak dapat diubah lagi.',
            ], 422);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required', 'string', 'max:100'],
        ]);

        $dateYmd = Carbon::parse($validated['booking_date'])->format('Y-m-d');
        $parsedRange = Booking::parseStrictTimeRange($validated['booking_time']);

        if ($parsedRange === null) {
            return response()->json([
                'message' => 'Format jam main tidak valid. Gunakan format rentang HH:MM - HH:MM (contoh: 08:00 - 11:00 (Paket 3 Jam)).',
            ], 422);
        }

        [$startMinutes, $endMinutes] = $parsedRange;

        if ($startMinutes < 480 || $endMinutes > 1320 || $endMinutes <= $startMinutes) {
            return response()->json(['message' => 'Jam main harus berada dalam jam operasional 08.00 – 22.00 WIB.'], 422);
        }

        $updated = DB::transaction(function () use ($booking, $validated, $dateYmd, $startMinutes, $endMinutes) {
            $overlap = Booking::query()
                ->where('id', '!=', $booking->id)
                ->whereDate('booking_date', $dateYmd)
                ->where('status', '!=', 'Ditolak Admin')
                ->where('start_minutes', '<', $endMinutes)
                ->where('end_minutes', '>', $startMinutes)
                ->lockForUpdate()
                ->exists();

            if ($overlap) {
                return false;
            }

            $booking->full_name = trim($validated['full_name']);
            $booking->phone_number = trim($validated['phone_number']);
            $booking->booking_date = $dateYmd;
            $booking->booking_time = trim($validated['booking_time']);
            $booking->start_minutes = $startMinutes;
            $booking->end_minutes = $endMinutes;
            $booking->price = Booking::resolvePrice($booking->booking_time, (bool) $booking->is_member);
            $booking->save();

            return true;
        });

        if (! $updated) {
            return response()->json([
                'message' => 'Jadwal pada tanggal dan jam tersebut bentrok dengan pesanan lain.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Data pemesanan {$booking->booking_code} berhasil diperbarui.",
            'orders' => $this->getPrioritizedOrders(),
        ]);
    }

    /**
     * Hapus data penyewaan oleh Admin (Fitur 2.6).
     */
    public function destroyBooking(Request $request, Booking $booking): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }

        $code = $booking->booking_code;
        if ($booking->payment_proof_path && Storage::disk('public')->exists($booking->payment_proof_path)) {
            Storage::disk('public')->delete($booking->payment_proof_path);
        }
        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => "Data penyewaan {$code} berhasil dihapus dan slot jadwal kembali tersedia.",
            'orders' => $this->getPrioritizedOrders(),
        ]);
    }

    /**
     * Tambah slot jadwal lapangan baru (Fitur 2.1).
     */
    public function storeSchedule(Request $request): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }

        $validated = $request->validate([
            'court_name' => ['required', 'string', 'max:120'],
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        [$startNorm, $endNorm, $label] = Schedule::buildSlotLabel($validated['start_time'], (int) $validated['duration_hours']);
        [$startMin, $endMin] = Booking::parseTimeRange($label);
        if ($startMin < 480 || $endMin > 1320) {
            return response()->json(['message' => 'Slot jadwal harus dalam jam operasional 08:00 – 22:00 WIB.'], 422);
        }

        if (Schedule::where('slot_label', $label)->exists()) {
            return response()->json(['message' => "Slot jadwal {$label} sudah terdaftar."], 422);
        }

        Schedule::create([
            'slot_label' => $label,
            'court_name' => trim($validated['court_name']),
            'start_time' => $startNorm,
            'end_time' => $endNorm,
            'duration_hours' => (int) $validated['duration_hours'],
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Slot jadwal {$label} berhasil ditambahkan.",
            'schedules' => $this->getSchedulesPayload(),
        ], 201);
    }

    /**
     * Ubah slot jadwal lapangan (Fitur 2.2).
     */
    public function updateSchedule(Request $request, Schedule $schedule): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }

        $validated = $request->validate([
            'court_name' => ['required', 'string', 'max:120'],
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:6'],
            'is_active' => ['required', 'boolean'],
        ]);

        [$startNorm, $endNorm, $label] = Schedule::buildSlotLabel($validated['start_time'], (int) $validated['duration_hours']);
        [$startMin, $endMin] = Booking::parseTimeRange($label);
        if ($startMin < 480 || $endMin > 1320) {
            return response()->json(['message' => 'Slot jadwal harus dalam jam operasional 08:00 – 22:00 WIB.'], 422);
        }

        if (Schedule::where('slot_label', $label)->where('id', '!=', $schedule->id)->exists()) {
            return response()->json(['message' => "Slot jadwal {$label} sudah dipakai slot lain."], 422);
        }

        $schedule->update([
            'slot_label' => $label,
            'court_name' => trim($validated['court_name']),
            'start_time' => $startNorm,
            'end_time' => $endNorm,
            'duration_hours' => (int) $validated['duration_hours'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        return response()->json([
            'success' => true,
            'message' => "Slot jadwal {$label} berhasil diperbarui.",
            'schedules' => $this->getSchedulesPayload(),
        ]);
    }

    /**
     * Hapus slot jadwal lapangan (Fitur 2.3).
     */
    public function destroySchedule(Request $request, Schedule $schedule): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }

        $label = $schedule->slot_label;
        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => "Slot jadwal {$label} berhasil dihapus.",
            'schedules' => $this->getSchedulesPayload(),
        ]);
    }

    /**
     * Ubah data penyewa/member oleh Admin (Fitur 1.2).
     */
    public function updateMember(Request $request, User $user): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }
        if ($user->role !== 'member') {
            return response()->json(['message' => 'Hanya akun penyewa (member) yang dapat diubah di menu ini.'], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Data penyewa {$user->name} berhasil diperbarui.",
            'members' => $this->getMembersPayload(),
        ]);
    }

    /**
     * Hapus data penyewa/member oleh Admin (Fitur 1.3).
     */
    public function destroyMember(Request $request, User $user): JsonResponse
    {
        if (! $request->session()->has('admin_id')) {
            return response()->json(['message' => 'Sesi admin telah berakhir.'], 401);
        }
        if ($user->role !== 'member') {
            return response()->json(['message' => 'Hanya akun penyewa (member) yang dapat dihapus di menu ini.'], 403);
        }

        $name = $user->name;
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => "Data penyewa {$name} berhasil dihapus.",
            'members' => $this->getMembersPayload(),
        ]);
    }

    /**
     * Melayani file gambar bukti pembayaran khusus untuk Admin yang login.
     */
    public function proof(Request $request, Booking $booking)
    {
        if (! $request->session()->has('admin_id')) {
            abort(403, 'Akses ditolak. Khusus petugas admin.');
        }

        if (! $booking->payment_proof_path || ! Storage::disk('public')->exists($booking->payment_proof_path)) {
            abort(404, 'Berkas bukti pembayaran tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($booking->payment_proof_path));
    }

    /**
     * Cetak nota resmi khusus Admin (dilarang jika Pending atau Ditolak).
     */
    public function receipt(Request $request, Booking $booking)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.index')->with('error', 'Silakan login sebagai Admin terlebih dahulu untuk mencetak nota.');
        }

        if ($booking->status !== 'Aktif / Terverifikasi') {
            abort(403, 'Nota resmi hanya dapat diterbitkan untuk pesanan yang sudah di-ACC / Terverifikasi oleh Admin.');
        }

        return view('admin.receipt', [
            'booking' => $booking,
            'printingAdmin' => $request->session()->get('admin_staff_name', 'Ariel Arendra'),
        ]);
    }

    private function getSchedulesPayload(): array
    {
        return Schedule::query()
            ->orderByDesc('duration_hours')
            ->orderBy('start_time')
            ->get()
            ->map(fn (Schedule $s) => [
                'id' => $s->id,
                'slot_label' => $s->slot_label,
                'court_name' => $s->court_name,
                'start_time' => $s->start_time,
                'end_time' => $s->end_time,
                'duration_hours' => $s->duration_hours,
                'is_active' => $s->is_active,
            ])
            ->values()
            ->all();
    }

    private function getMembersPayload(): array
    {
        return User::query()
            ->where('role', 'member')
            ->withCount('bookings')
            ->orderBy('name')
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'phone' => $u->phone,
                'bookings_count' => $u->bookings_count,
                'joined_at' => $u->created_at ? $u->created_at->format('d/m/Y') : '-',
            ])
            ->values()
            ->all();
    }

    /**
     * Urutan prioritas antrean admin:
     * 1. Member + Pending Verifikasi (Paling Atas)
     * 2. Tamu + Pending Verifikasi
     * 3. Member + Terverifikasi
     * 4. Tamu + Terverifikasi
     * 5. Ditolak Admin
     */
    private function getPrioritizedOrders(): array
    {
        return Booking::query()
            ->orderByRaw("
                CASE
                    WHEN is_member = 1 AND status = 'Pending Verifikasi' THEN 1
                    WHEN status = 'Pending Verifikasi' THEN 2
                    WHEN is_member = 1 AND status = 'Aktif / Terverifikasi' THEN 3
                    WHEN status = 'Aktif / Terverifikasi' THEN 4
                    ELSE 5
                END ASC
            ")
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Booking $b) => $b->toFrontendArray(true))
            ->values()
            ->all();
    }
}
