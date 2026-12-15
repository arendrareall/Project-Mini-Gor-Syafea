<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    private const STANDARD_SLOTS = [
        '08:00 - 11:00 (Paket 3 Jam)',
        '13:00 - 16:00 (Paket 3 Jam)',
        '16:00 - 19:00 (Paket 3 Jam)',
        '19:00 - 22:00 (Paket 3 Jam)',
        '08:00 - 09:00 (Per Jam)',
        '09:00 - 10:00 (Per Jam)',
    ];

    /**
     * Halaman utama jadwal dan pemesanan lapangan.
     */
    public function index(Request $request)
    {
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        $activeBookings = $this->getActiveBookingsPayload();

        return view('booking.index', [
            'selectedDate' => $selectedDate,
            'standardSlots' => $this->getStandardSlots(),
            'initialBookings' => $activeBookings,
        ]);
    }

    /**
     * API JSON jadwal aktif untuk pembaruan dinamis dari database.
     */
    public function scheduleData(Request $request): JsonResponse
    {
        $date = $request->query('date');
        $query = Booking::query()->where('status', '!=', 'Ditolak Admin');

        if ($date) {
            $query->whereDate('booking_date', $date);
        }

        $bookings = $query->orderBy('start_minutes')->get()
            ->map(fn (Booking $b) => $b->toFrontendArray());

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    /**
     * API JSON riwayat penyewaan dari database untuk modal Riwayat (Tamu & Member).
     */
    public function history(Request $request): JsonResponse
    {
        $memberName = $request->session()->get('member_name');
        $memberId = $request->session()->get('member_id');
        $search = trim((string) $request->query('q', ''));

        $query = Booking::query()->orderByDesc('created_at')->orderByDesc('id');

        if ($search !== '') {
            $records = (clone $query)
                ->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', '%' . $search . '%')
                        ->orWhere('full_name', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'like', '%' . $search . '%');
                })
                ->limit(25)
                ->get();
        } elseif ($memberName) {
            $records = (clone $query)
                ->where(function ($q) use ($memberId, $memberName) {
                    if ($memberId) {
                        $q->where('user_id', $memberId);
                    }
                    $q->orWhere('full_name', 'like', '%' . $memberName . '%')
                        ->orWhere('user_type', 'like', '%' . $memberName . '%');
                })
                ->get();
        } else {
            $guestIds = $request->session()->get('guest_booking_ids', []);
            if (! empty($guestIds)) {
                $records = Booking::query()
                    ->whereIn('id', $guestIds)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->get();
            } else {
                $records = Booking::query()
                    ->where('is_member', false)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(15)
                    ->get();
            }
        }

        return response()->json([
            'member_name' => $memberName,
            'search' => $search,
            'history' => $records->map(fn (Booking $b) => $b->toFrontendArray())->values(),
        ]);
    }

    /**
     * Halaman formulir pemesanan & checkout pembayaran.
     */
    public function create(Request $request)
    {
        $memberName = $request->session()->get('member_name');
        $isMember = (bool) $memberName;

        $slots = $this->getStandardSlots();
        $dateYmd = $request->query('date', Carbon::today()->format('Y-m-d'));
        $slotTime = $request->query('time', $slots[0] ?? self::STANDARD_SLOTS[0]);

        try {
            $parsedDate = Carbon::parse($dateYmd)->startOfDay();
        } catch (\Throwable $e) {
            return redirect()->route('booking.index')->with('error', 'Format tanggal sewa tidak valid.');
        }

        $today = Carbon::today();
        $maxGuest = $today->copy()->addDays(7);

        if ($parsedDate->lt($today)) {
            return redirect()->route('booking.index')->with('error', 'Tidak dapat memesan jadwal pada tanggal yang sudah lewat.');
        }

        if (! $isMember && $parsedDate->gt($maxGuest)) {
            return redirect()->route('booking.index')->with('error', 'Tamu biasa hanya dapat memesan maksimal 7 hari ke depan. Silakan login sebagai Member untuk akses tanggal bebas.');
        }

        [$startMinutes, $endMinutes] = Booking::parseTimeRange($slotTime);
        if (Booking::hasTimeOverlap($parsedDate->format('Y-m-d'), $startMinutes, $endMinutes)) {
            return redirect()->route('booking.index')->with('error', 'Slot jam tersebut bertabrakan dengan jadwal yang sudah dipesan. Silakan pilih jam lain.');
        }

        $priceNumeric = Booking::resolvePrice($slotTime, $isMember);

        return view('booking.form', [
            'bookingDateYmd' => $parsedDate->format('Y-m-d'),
            'bookingDateFormatted' => $parsedDate->format('d-m-Y'),
            'bookingTime' => $slotTime,
            'bookingPriceNumeric' => $priceNumeric,
            'bookingPriceFormatted' => 'Rp ' . number_format($priceNumeric, 0, ',', '.'),
            'userType' => $isMember ? "Member ({$memberName})" : 'Tamu (Regular)',
            'isMember' => $isMember,
            'memberName' => $memberName,
        ]);
    }

    /**
     * Simpan pesanan sewa lapangan ke database & unggah bukti pembayaran ke storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'in:qris,bca,mandiri,gopay'],
            'payment_proof' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'payment_proof.required' => 'Wajib mengunggah foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'Bukti pembayaran harus berupa berkas gambar (JPG, PNG, atau WEBP).',
        ]);

        $memberId = $request->session()->get('member_id');
        $memberName = $request->session()->get('member_name');
        $isMember = (bool) $memberName;

        $parsedDate = Carbon::parse($validated['booking_date'])->startOfDay();
        $today = Carbon::today();
        $maxGuest = $today->copy()->addDays(7);

        if ($parsedDate->lt($today)) {
            return $this->errorResponse($request, 'Tanggal pemesanan tidak boleh di masa lalu.');
        }

        if (! $isMember && $parsedDate->gt($maxGuest)) {
            return $this->errorResponse($request, 'Tamu biasa hanya dapat memesan maksimal 7 hari ke depan.');
        }

        $dateYmd = $parsedDate->format('Y-m-d');
        [$startMinutes, $endMinutes] = Booking::parseTimeRange($validated['booking_time']);

        $proofFile = $request->file('payment_proof');
        $proofPath = $proofFile->store('bukti_bayar', 'public');
        $proofName = $proofFile->getClientOriginalName();

        $priceNumeric = Booking::resolvePrice($validated['booking_time'], $isMember);

        $booking = DB::transaction(function () use ($validated, $dateYmd, $startMinutes, $endMinutes, $priceNumeric, $isMember, $memberId, $memberName, $proofPath, $proofName) {
            if (Booking::hasTimeOverlap($dateYmd, $startMinutes, $endMinutes)) {
                return null;
            }

            do {
                $code = '#GOR-' . random_int(1000, 9999);
            } while (Booking::where('booking_code', $code)->exists());

            return Booking::create([
                'booking_code' => $code,
                'user_id' => $memberId,
                'full_name' => trim($validated['full_name']),
                'phone_number' => trim($validated['phone_number']),
                'address' => trim($validated['address']),
                'user_type' => $isMember ? "Member Syafea ({$memberName})" : 'Tamu (Regular)',
                'is_member' => $isMember,
                'booking_date' => $dateYmd,
                'booking_time' => $validated['booking_time'],
                'start_minutes' => $startMinutes,
                'end_minutes' => $endMinutes,
                'price' => $priceNumeric,
                'payment_method' => $validated['payment_method'],
                'payment_proof_path' => $proofPath,
                'payment_proof_name' => $proofName,
                'status' => 'Pending Verifikasi', // Semua pesanan wajib ACC Admin terlebih dahulu
                'verified_by' => null,
                'verified_at' => null,
            ]);
        });

        if (! $booking) {
            Storage::disk('public')->delete($proofPath);
            return $this->errorResponse($request, 'Maaf, slot jadwal ini baru saja dipesan oleh pengguna lain.');
        }

        if (! $isMember) {
            $guestIds = $request->session()->get('guest_booking_ids', []);
            array_unshift($guestIds, $booking->id);
            $request->session()->put('guest_booking_ids', array_slice($guestIds, 0, 20));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'booking' => $booking->toFrontendArray(),
            ]);
        }

        return redirect()->route('booking.index')->with('success', "Pemesanan {$booking->booking_code} berhasil dikirim! Status: Menunggu ACC Admin.");
    }

    private function getStandardSlots(): array
    {
        try {
            $slots = Schedule::query()
                ->where('is_active', true)
                ->orderByDesc('duration_hours')
                ->orderBy('start_time')
                ->pluck('slot_label')
                ->all();

            if (! empty($slots)) {
                return $slots;
            }
        } catch (\Throwable $e) {
            // Fallback ke konstanta jika tabel schedules belum dimigrasi
        }

        return self::STANDARD_SLOTS;
    }

    private function getActiveBookingsPayload(): array
    {
        return Booking::query()
            ->where('status', '!=', 'Ditolak Admin')
            ->orderBy('booking_date')
            ->orderBy('start_minutes')
            ->get()
            ->map(fn (Booking $b) => [
                'booking_date' => $b->booking_date->format('Y-m-d'),
                'formatted_date' => $b->formatted_date,
                'booking_time' => $b->booking_time,
                'start_minutes' => $b->start_minutes,
                'end_minutes' => $b->end_minutes,
                'status' => $b->status,
            ])
            ->values()
            ->all();
    }

    private function errorResponse(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->withInput()->with('error', $message);
    }
}
