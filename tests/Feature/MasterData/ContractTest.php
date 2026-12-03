<?php

use App\Enums\Priority;
use App\Models\Contract;
use App\Models\ContractWorkHour;
use Carbon\CarbonImmutable;

it('tidak memberikan parameter SLA bawaan', function () {
    $contract = Contract::factory()->create();

    expect($contract->slaTargets()->count())->toBe(0)
        ->and($contract->isReadyForTickets())->toBeFalse();
});

it('menyimpan target respons per prioritas dan target penyelesaian internal', function () {
    $contract = Contract::factory()->create();

    $contract->slaTargets()->createMany([
        ['priority' => 'P1', 'response_work_hours' => 1, 'internal_resolution_work_hours' => 4],
        ['priority' => 'P3', 'response_work_hours' => 2, 'internal_resolution_work_hours' => 24],
    ]);

    $contract->load('slaTargets');

    expect($contract->slaTargetFor(Priority::P1)->response_work_hours)->toBe('1.00')
        ->and($contract->slaTargetFor(Priority::P3)->internal_resolution_work_hours)->toBe('24.00')
        ->and($contract->slaTargetFor(Priority::P4))->toBeNull();
});

it('kontrak siap dipakai hanya jika parameter SLA dan jam kerja lengkap', function () {
    $contract = Contract::factory()->create(['calculation_basis' => 'work_hours']);

    $contract->slaTargets()->create(['priority' => 'P3', 'response_work_hours' => 2]);

    expect($contract->fresh()->isReadyForTickets())->toBeFalse();

    ContractWorkHour::factory()->create([
        'contract_id' => $contract->id,
        'day_of_week' => 1,
    ]);

    expect($contract->fresh()->isReadyForTickets())->toBeTrue();
});

it('menganggap kontrak aktif hanya pada rentang tanggalnya', function () {
    $contract = Contract::factory()->create([
        'starts_at' => '2026-01-01',
        'ends_at' => '2026-12-31',
    ]);

    expect($contract->isActiveOn(CarbonImmutable::parse('2026-06-01')))->toBeTrue()
        ->and($contract->isActiveOn(CarbonImmutable::parse('2027-01-01')))->toBeFalse();
});
