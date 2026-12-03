<?php

namespace App\Services\Sla;

use App\Models\Contract;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Satu pintu perhitungan durasi SLA.
 *
 * Basis hitungan dibaca dari kontrak (`work_hours` atau `calendar`).
 * Tidak ada durasi bawaan di kode.
 */
class SlaClock
{
    public function __construct(private readonly WorkHourCalculator $workHours) {}

    public function elapsedHours(Contract $contract, CarbonInterface $start, CarbonInterface $end): float
    {
        $from = CarbonImmutable::instance($start);
        $to = CarbonImmutable::instance($end);

        if ($from->greaterThanOrEqualTo($to)) {
            return 0.0;
        }

        return match ($contract->calculation_basis) {
            'calendar' => round($from->diffInMinutes($to) / 60, 4),
            default => $this->workHours->hoursBetween($contract, $from, $to),
        };
    }

    /**
     * Waktu mulai hitung efektif: jika laporan di luar jam kerja,
     * hitungan dimulai pada jam kerja berikutnya.
     */
    public function effectiveStart(Contract $contract, CarbonInterface $reportedAt): CarbonImmutable
    {
        $reported = CarbonImmutable::instance($reportedAt);

        if ($contract->calculation_basis === 'calendar') {
            return $reported;
        }

        $sameDay = CarbonImmutable::parse($reported->toDateString(), $reported->timezone);

        $windows = $contract->workHours()
            ->where('day_of_week', $reported->dayOfWeekIso)
            ->orderBy('start_time')
            ->get();

        foreach ($windows as $window) {
            $start = CarbonImmutable::parse(
                $sameDay->toDateString().' '.$window->start_time,
                $reported->timezone
            );
            $end = CarbonImmutable::parse(
                $sameDay->toDateString().' '.$window->end_time,
                $reported->timezone
            );

            if ($reported->betweenIncluded($start, $end)) {
                return $reported;
            }

            if ($reported->lessThan($start)) {
                return $start;
            }
        }

        // Cari jendela kerja berikutnya sampai 14 hari ke depan.
        for ($offset = 1; $offset <= 14; $offset++) {
            $day = $sameDay->addDays($offset);

            $next = $contract->workHours()
                ->where('day_of_week', $day->dayOfWeekIso)
                ->orderBy('start_time')
                ->first();

            if ($next !== null) {
                return CarbonImmutable::parse(
                    $day->toDateString().' '.$next->start_time,
                    $reported->timezone
                );
            }
        }

        return $reported;
    }
}
