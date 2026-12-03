<?php

namespace App\Services\Sla;

use App\Models\Contract;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Menghitung durasi jam kerja sesuai jadwal dan hari libur pada satu kontrak.
 *
 * Semua perhitungan dilakukan di zona waktu aplikasi (WIB). Nilai jadwal
 * berasal dari tabel contract_work_hours, bukan hardcode.
 */
class WorkHourCalculator
{
    public function hoursBetween(Contract $contract, CarbonInterface $start, CarbonInterface $end): float
    {
        $timezone = config('app.timezone', 'Asia/Jakarta');

        $from = CarbonImmutable::instance($start)->setTimezone($timezone);
        $to = CarbonImmutable::instance($end)->setTimezone($timezone);

        if ($from->greaterThanOrEqualTo($to)) {
            return 0.0;
        }

        $windows = $contract->workHours()
            ->get()
            ->groupBy('day_of_week');

        if ($windows->isEmpty()) {
            return 0.0;
        }

        $holidays = $contract->holidays()
            ->pluck('date')
            ->map(fn ($date) => CarbonImmutable::parse($date)->toDateString())
            ->flip();

        $totalMinutes = 0.0;
        $cursor = $from->startOfDay();
        $lastDay = $to->startOfDay();

        while ($cursor->lessThanOrEqualTo($lastDay)) {
            if (! $holidays->has($cursor->toDateString())) {
                $dayWindows = $windows->get($cursor->dayOfWeekIso, collect());

                foreach ($dayWindows as $window) {
                    $windowStart = CarbonImmutable::parse(
                        $cursor->toDateString().' '.$window->start_time,
                        $timezone
                    );
                    $windowEnd = CarbonImmutable::parse(
                        $cursor->toDateString().' '.$window->end_time,
                        $timezone
                    );

                    $overlapStart = $from->greaterThan($windowStart) ? $from : $windowStart;
                    $overlapEnd = $to->lessThan($windowEnd) ? $to : $windowEnd;

                    if ($overlapEnd->greaterThan($overlapStart)) {
                        $totalMinutes += $overlapStart->diffInMinutes($overlapEnd);
                    }
                }
            }

            $cursor = $cursor->addDay();
        }

        return round($totalMinutes / 60, 4);
    }
}
