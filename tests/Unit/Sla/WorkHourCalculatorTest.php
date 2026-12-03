<?php

use App\Models\Contract;
use App\Models\ContractWorkHour;
use App\Services\Sla\SlaClock;
use App\Services\Sla\WorkHourCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

/**
 * US-SLA-06: jam kerja, hari libur, dan zona waktu dibaca dari kontrak.
 *
 * Jadwal uji: Senin–Jumat 08.00–16.00, zona WIB.
 */
function contractWithSchedule(array $holidays = [], string $basis = 'work_hours'): Contract
{
    $contract = Contract::factory()->create([
        'calculation_basis' => $basis,
    ]);

    foreach (range(1, 5) as $day) {
        ContractWorkHour::factory()->create([
            'contract_id' => $contract->id,
            'day_of_week' => $day,
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);
    }

    foreach ($holidays as $date) {
        $contract->holidays()->create([
            'date' => $date,
            'description' => 'Libur uji',
        ]);
    }

    return $contract->fresh(['workHours', 'holidays']);
}

it('menghitung 1,5 jam kerja untuk laporan Jumat 15.30 dan balasan Senin 09.00', function () {
    $contract = contractWithSchedule();

    $start = CarbonImmutable::parse('2026-11-27 15:30:00', 'Asia/Jakarta'); // Jumat
    $end = CarbonImmutable::parse('2026-11-30 09:00:00', 'Asia/Jakarta');   // Senin

    $hours = app(WorkHourCalculator::class)->hoursBetween($contract, $start, $end);

    expect($hours)->toBe(1.5);
});

it('tidak menghitung hari libur pada kontrak', function () {
    // Senin 30 November 2026 diliburkan.
    $contract = contractWithSchedule(['2026-11-30']);

    $start = CarbonImmutable::parse('2026-11-27 15:30:00', 'Asia/Jakarta');
    $end = CarbonImmutable::parse('2026-12-01 09:00:00', 'Asia/Jakarta'); // Selasa

    $hours = app(WorkHourCalculator::class)->hoursBetween($contract, $start, $end);

    // Jumat 15.30–16.00 = 0,5 jam; Senin libur; Selasa 08.00–09.00 = 1 jam.
    expect($hours)->toBe(1.5);
});

it('mengembalikan nol bila rentang berada di luar jam kerja', function () {
    $contract = contractWithSchedule();

    $start = CarbonImmutable::parse('2026-11-27 17:00:00', 'Asia/Jakarta');
    $end = CarbonImmutable::parse('2026-11-27 18:00:00', 'Asia/Jakarta');

    expect(app(WorkHourCalculator::class)->hoursBetween($contract, $start, $end))->toBe(0.0);
});

it('menghitung jam kalender bila basis kontrak adalah jam kalender', function () {
    $contract = Contract::factory()->create(['calculation_basis' => 'calendar']);

    $start = CarbonImmutable::parse('2026-11-27 15:30:00', 'Asia/Jakarta');
    $end = CarbonImmutable::parse('2026-11-30 09:00:00', 'Asia/Jakarta');

    expect(app(SlaClock::class)->elapsedHours($contract, $start, $end))
        ->toBe(65.5);
});

it('memulai hitungan pada jam kerja berikutnya untuk laporan di luar jam kerja', function () {
    $contract = contractWithSchedule();

    $reported = CarbonImmutable::parse('2026-11-27 17:00:00', 'Asia/Jakarta'); // Jumat sore

    $effective = app(SlaClock::class)->effectiveStart($contract, $reported);

    expect($effective->toDateTimeString())->toBe('2026-11-30 08:00:00');
});

it('menolak kontrak tanpa pengaturan jam kerja sebagai siap pakai', function () {
    $contract = Contract::factory()->create(['calculation_basis' => 'work_hours']);
    $contract->slaTargets()->create([
        'priority' => 'P3',
        'response_work_hours' => 2,
    ]);

    expect($contract->isReadyForTickets())->toBeFalse();
});
