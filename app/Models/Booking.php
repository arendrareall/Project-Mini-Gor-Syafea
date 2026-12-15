<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'full_name',
        'phone_number',
        'address',
        'user_type',
        'is_member',
        'booking_date',
        'booking_time',
        'start_minutes',
        'end_minutes',
        'price',
        'payment_method',
        'payment_proof_path',
        'payment_proof_name',
        'status',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'is_member' => 'boolean',
            'start_minutes' => 'integer',
            'end_minutes' => 'integer',
            'price' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->booking_date ? $this->booking_date->format('d-m-Y') : '';
    }

    public function getScheduleAttribute(): string
    {
        return $this->formatted_date . ' (' . $this->booking_time . ')';
    }

    /**
     * Strictly parse start & end minutes from slot string e.g. "08:00 - 11:00 (Paket 3 Jam)".
     */
    public static function parseStrictTimeRange(string $timeStr): ?array
    {
        if (preg_match('/(\d{2})[:.](\d{2})\s*-\s*(\d{2})[:.](\d{2})/', $timeStr, $m)) {
            $h1 = (int) $m[1];
            $m1 = (int) $m[2];
            $h2 = (int) $m[3];
            $m2 = (int) $m[4];

            if ($h1 <= 23 && $m1 <= 59 && $h2 <= 23 && $m2 <= 59) {
                $start = ($h1 * 60) + $m1;
                $end = ($h2 * 60) + $m2;
                if ($end > $start) {
                    return [$start, $end];
                }
            }
        }

        return null;
    }

    /**
     * Parse start & end minutes from slot string e.g. "08:00 - 11:00 (Paket 3 Jam)".
     */
    public static function parseTimeRange(string $timeStr): array
    {
        return self::parseStrictTimeRange($timeStr) ?? [480, 540];
    }

    /**
     * Authoritative server-side pricing based on slot duration and membership.
     */
    public static function resolvePrice(string $timeStr, bool $isMember): int
    {
        [$start, $end] = self::parseTimeRange($timeStr);
        $hours = max(1, (int) round(($end - $start) / 60));

        if ($hours > 3) {
            $base3 = $isMember ? 40000 : 50000;
            $extra = ($hours - 3) * ($isMember ? 15000 : 20000);
            return $base3 + $extra;
        }
        if ($hours === 3 || str_contains($timeStr, '3 Jam')) {
            return $isMember ? 40000 : 50000;
        }
        if ($hours === 2 || str_contains($timeStr, '2 Jam')) {
            return $isMember ? 28000 : 35000;
        }

        return $isMember ? 15000 : 20000;
    }

    /**
     * Check whether a requested date & time range overlaps any active/pending booking.
     */
    public static function hasTimeOverlap(string $ymdDate, int $startMinutes, int $endMinutes, ?int $excludeBookingId = null): bool
    {
        return self::query()
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->whereDate('booking_date', $ymdDate)
            ->where('status', '!=', 'Ditolak Admin')
            ->where('start_minutes', '<', $endMinutes)
            ->where('end_minutes', '>', $startMinutes)
            ->exists();
    }

    /**
     * Format booking as a clean array for frontend JSON responses.
     */
    public function toFrontendArray(bool $includeAdminLinks = false): array
    {
        $data = [
            'id' => $this->id,
            'code' => $this->booking_code,
            'date' => $this->created_at ? $this->created_at->format('d-m-Y') : $this->formatted_date,
            'booking_date' => $this->booking_date ? $this->booking_date->format('Y-m-d') : null,
            'formatted_date' => $this->formatted_date,
            'booking_time' => $this->booking_time,
            'start_minutes' => $this->start_minutes,
            'end_minutes' => $this->end_minutes,
            'schedule' => $this->schedule,
            'name' => $this->full_name,
            'phone' => $this->phone_number,
            'type' => $this->user_type,
            'is_member' => $this->is_member,
            'price' => $this->formatted_price,
            'price_numeric' => $this->price,
            'method' => strtoupper($this->payment_method),
            'status' => $this->status,
            'verified_by' => $this->verified_by,
            'verified_at' => $this->verified_at ? $this->verified_at->format('d/m/Y H:i') : null,
        ];

        if ($includeAdminLinks) {
            $data['proof_name'] = $this->payment_proof_name;
            $data['proof_url'] = $this->payment_proof_path ? route('admin.proof', $this->id) : null;
            $data['receipt_url'] = route('admin.receipt', $this->id);
        }

        return $data;
    }
}
