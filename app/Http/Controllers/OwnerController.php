<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Menampilkan dashboard pemilik, rekap finansial, dan grafik pendapatan.
     * Data hanya dikirim jika sesi Pemilik sudah login.
     */
    public function index(Request $request)
    {
        $isLoggedIn = $request->session()->has('owner_id');

        return view('owner.dashboard', [
            'isOwnerLoggedIn' => $isLoggedIn,
            'initialReport' => $isLoggedIn ? $this->buildReportData() : null,
        ]);
    }

    /**
     * API JSON laporan terfilter tanggal dan mode grafik (harian / bulanan).
     */
    public function report(Request $request): JsonResponse
    {
        if (! $request->session()->has('owner_id')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        return response()->json($this->buildReportData($startDate, $endDate));
    }

    private function buildReportData(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Booking::query()->orderBy('booking_date')->orderBy('start_minutes');

        if ($startDate) {
            $query->whereDate('booking_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('booking_date', '<=', $endDate);
        }

        $bookings = $query->get();

        $totalRevenue = $bookings
            ->where('status', 'Aktif / Terverifikasi')
            ->sum('price');

        return [
            'total_revenue' => $totalRevenue,
            'total_transactions' => $bookings->count(),
            'transactions' => $bookings->map(fn (Booking $b) => $b->toFrontendArray())->values()->all(),
        ];
    }
}
