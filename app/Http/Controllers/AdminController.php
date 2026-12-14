<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin verifikasi pesanan.
     * Data transaksi hanya dikirim ke client jika sesi Admin sudah login.
     */
    public function index(Request $request)
    {
        $isLoggedIn = $request->session()->has('admin_id');
        $staffName = $request->session()->get('admin_staff_name', 'Ariel Arendra');

        return view('admin.dashboard', [
            'isAdminLoggedIn' => $isLoggedIn,
            'adminStaffName' => $staffName,
            'initialOrders' => $isLoggedIn ? $this->getPrioritizedOrders() : [],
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
     * Verifikasi (ACC) atau tolak pesanan sewa lapangan.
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
