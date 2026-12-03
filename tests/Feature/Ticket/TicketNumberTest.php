<?php

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\Unit;
use App\Services\Ticket\TicketService;

beforeEach(function () {
    $this->helpdesk = userWithRole('helpdesk');
});

it('menghasilkan nomor tiket dengan format TKT-YYMM-0001 berurutan per bulan', function () {
    $this->actingAs($this->helpdesk);

    $service = app(TicketService::class);

    $first = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    $second = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    expect($first->fresh()->nomor_tiket)->toBe('TKT-'.now()->format('y').now()->format('m').'-0001')
        ->and($second->fresh()->nomor_tiket)->toBe('TKT-'.now()->format('y').now()->format('m').'-0002');
});

it('tidak pernah memakai nomor tiket yang sama, termasuk tiket yang dibatalkan', function () {
    $this->actingAs($this->helpdesk);

    $service = app(TicketService::class);

    $first = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    $first->forceFill([
        'status' => TicketStatus::Cancelled,
        'alasan_pembatalan' => 'Duplikat laporan.',
    ])->save();

    $second = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    expect($second->fresh()->nomor_tiket)->not->toBe($first->fresh()->nomor_tiket)
        ->and(Ticket::find($first->id))->not->toBeNull();
});

it('tidak mengubah nomor tiket setelah tiket dibuat', function () {
    $this->actingAs($this->helpdesk);

    $service = app(TicketService::class);

    $first = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    $nomor = $first->fresh()->nomor_tiket;

    $second = $service->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    expect($second->fresh()->nomor_tiket)->not->toBe($nomor)
        ->and($first->fresh()->nomor_tiket)->toBe($nomor);
});
