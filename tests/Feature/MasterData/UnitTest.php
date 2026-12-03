<?php

use App\Enums\ServiceStatus;
use App\Models\Location;
use App\Models\Unit;
use App\Models\UnitLocationHistory;
use Illuminate\Database\QueryException;

it('menolak nomor seri unit duplikat', function () {
    Unit::factory()->create(['serial_number' => 'KOS-001']);

    Unit::factory()->create(['serial_number' => 'KOS-001']);
})->throws(QueryException::class);

it('menghitung status layanan unit dari tanggal masa layanan', function () {
    $active = Unit::factory()->create([
        'bast_date' => '2026-01-01',
        'service_end_date' => '2026-12-31',
    ]);

    $ended = Unit::factory()->create([
        'bast_date' => '2024-01-01',
        'service_end_date' => '2025-01-01',
    ]);

    expect($active->effectiveServiceStatus())->toBe(ServiceStatus::Include)
        ->and($ended->effectiveServiceStatus())->toBe(ServiceStatus::Ended);
});

it('menyimpan riwayat saat unit dipindahkan ke lokasi lain', function () {
    $unit = Unit::factory()->create();
    $oldLocation = $unit->location;
    $newLocation = Location::factory()->create(['client_id' => $oldLocation->client_id]);
    $admin = userWithRole('admin');

    $unit->moveTo($newLocation, $admin, 'Relokasi kiosk');

    expect($unit->fresh()->location_id)->toBe($newLocation->id)
        ->and(UnitLocationHistory::count())->toBe(1);

    $history = UnitLocationHistory::first();

    expect($history->from_location_id)->toBe($oldLocation->id)
        ->and($history->to_location_id)->toBe($newLocation->id)
        ->and($history->changed_by)->toBe($admin->id)
        ->and($history->reason)->toBe('Relokasi kiosk');
});

it('mencari unit berdasarkan sebagian nomor seri atau nama lokasi', function () {
    $location = Location::factory()->create(['name' => 'Kantor Sawahlunto']);
    $unit = Unit::factory()->create([
        'serial_number' => 'KOS-SWL-0001',
        'location_id' => $location->id,
    ]);

    expect(Unit::search('SWL')->pluck('id')->all())->toBe([$unit->id])
        ->and(Unit::search('Sawahlunto')->pluck('id')->all())->toBe([$unit->id])
        ->and(Unit::search('Tidak Ada')->count())->toBe(0);
});
