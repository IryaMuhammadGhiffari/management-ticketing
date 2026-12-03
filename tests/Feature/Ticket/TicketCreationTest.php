<?php

use App\Enums\ServiceStatus;
use App\Enums\TicketStatus;
use App\Models\Activity;
use App\Models\Ticket;
use App\Models\Unit;
use App\Services\Ticket\TicketService;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->helpdesk = userWithRole('helpdesk');
});

it('membuat tiket dengan unit, deskripsi, waktu laporan, dan nama PIC pelapor', function () {
    $this->actingAs($this->helpdesk);

    $unit = Unit::factory()->create();

    $ticket = app(TicketService::class)->create([
        'unit_id' => $unit->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
        'pelapor_kontak' => '081234567890',
    ], $this->helpdesk);

    $fresh = $ticket->fresh();

    expect($fresh)->not->toBeNull()
        ->and($fresh->unit_id)->toBe($unit->id)
        ->and($fresh->deskripsi)->toBe('Kiosk tidak merespons laporan keluhan pengguna.')
        ->and($fresh->waktu_laporan)->not->toBeNull()
        ->and($fresh->pelapor_nama)->toBe('Bapenda Kepulauan Mentawai')
        ->and($fresh->waktu_input)->not->toBeNull()
        ->and($fresh->status)->toBeInstanceOf(TicketStatus::class)
        ->and($fresh->status->value)->toBe('baru')
        ->and($fresh->dalam_masa_layanan)->toBeTrue()
        ->and($fresh->dihitung_sla)->toBeTrue()
        ->and($fresh->sumber)->toBe('whatsapp_manual');
});

it('menolak tiket tanpa unit dan menampilkan pesan wajib memilih unit', function () {
    $this->actingAs($this->helpdesk);

    try {
        app(TicketService::class)->create([
            'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
            'waktu_laporan' => now()->subHours(2),
            'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
        ], $this->helpdesk);

        $this->fail('Tiket tanpa unit seharusnya ditolak.');
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey('unit_id');
    }

    expect(Ticket::where('deskripsi', 'Kiosk tidak merespons laporan keluhan pengguna.')->exists())->toBeFalse();
});

it('menurunkan data klien lokasi dan status kontrak dari unit tiket', function () {
    $this->actingAs($this->helpdesk);

    $unit = Unit::factory()->create();

    $ticket = app(TicketService::class)->create([
        'unit_id' => $unit->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    $fresh = $ticket->fresh();

    expect($fresh->unit)->not->toBeNull()
        ->and($fresh->unit->location->client->name)->not->toBeEmpty()
        ->and($fresh->unit->effectiveServiceStatus())->toBeInstanceOf(ServiceStatus::class);
});

it('mencatat pembuatan tiket di audit log', function () {
    $this->actingAs($this->helpdesk);

    $ticket = app(TicketService::class)->create([
        'unit_id' => Unit::factory()->create()->id,
        'deskripsi' => 'Kiosk tidak merespons laporan keluhan pengguna.',
        'waktu_laporan' => now()->subHours(2),
        'pelapor_nama' => 'Bapenda Kepulauan Mentawai',
    ], $this->helpdesk);

    $log = Activity::query()
        ->where('subject_type', Ticket::class)
        ->where('event', 'created')
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->causer_id)->toBe($this->helpdesk->id);
});
