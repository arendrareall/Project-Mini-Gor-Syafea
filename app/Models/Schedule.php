<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'slot_label',
        'court_name',
        'start_time',
        'end_time',
        'duration_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Format standard slot label matching Booking::parseTimeRange & resolvePrice.
     */
    public static function buildSlotLabel(string $startTime, int $durationHours): array
    {
        [$h, $m] = array_map('intval', explode(':', $startTime));
        $startMin = $h * 60 + $m;
        $endMin = $startMin + ($durationHours * 60);

        $startNorm = sprintf('%02d:%02d', intdiv($startMin, 60), $startMin % 60);
        $endNorm = sprintf('%02d:%02d', intdiv($endMin, 60), $endMin % 60);

        $suffix = $durationHours === 3 ? 'Paket 3 Jam' : ($durationHours === 1 ? 'Per Jam' : "{$durationHours} Jam");
        $label = "{$startNorm} - {$endNorm} ({$suffix})";

        return [$startNorm, $endNorm, $label];
    }
}
