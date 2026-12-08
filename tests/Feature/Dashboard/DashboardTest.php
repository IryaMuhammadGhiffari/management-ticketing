<?php

use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\Unit;

function dashboardTicket(array $attributes = []): Ticket
{
    $location = Location::factory()->create();
    $unit = Unit::factory()->create(['location_id' => $location->id]);
    $category = Category::firstOrCreate(
        ['name' => 'Perangkat keras', 'subcategory' => 'Printer'],
        [
            'responsible_party' => 'egzy',
            'sla_treatment' => 'running',
            'is_active' => true,
        ]
    );

    return Ticket::factory()->create(array_merge([
        'unit_id' => $unit->id,
        'kategori_id' => $category->id,
        'waktu_laporan' => now(),
        'status' => TicketStatus::New,
    ], $attributes));
}

it('menampilkan dashboard tiket dengan data terbaru', function () {
    $ticket = dashboardTicket();

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('dashboard-root', false)
        ->assertSee('window.__DASHBOARD__', false)
        ->assertSee('Perangkat keras')
        ->assertSee('Printer')
        ->assertSee($ticket->nomor_tiket);
});

it('memfilter tiket berdasarkan bulan laporan', function () {
    $current = dashboardTicket(['waktu_laporan' => now()]);
    $old = dashboardTicket(['waktu_laporan' => now()->subMonths(2)]);

    $this->get('/?bulan='.now()->format('Y-m'))
        ->assertOk()
        ->assertSee($current->nomor_tiket)
        ->assertDontSee($old->nomor_tiket);
});

it('tidak menampilkan tiket yang dibatalkan', function () {
    $cancelled = dashboardTicket([
        'waktu_laporan' => now(),
        'status' => TicketStatus::Cancelled,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee($cancelled->nomor_tiket);
});

it('menyimpan status dan catatan dari panel detail', function () {
    $ticket = dashboardTicket([
        'status' => TicketStatus::New,
        'waktu_laporan' => now()->subHour(),
    ]);

    $this->post(route('dashboard.tickets.status', $ticket), [
        'dashboard_status' => 'selesai',
        'catatan' => 'Sudah diganti dan diuji.',
    ])->assertRedirect();

    $ticket->refresh();

    expect($ticket->status)->toBe(TicketStatus::Closed)
        ->and($ticket->catatan)->toBe('Sudah diganti dan diuji.')
        ->and($ticket->waktu_selesai)->not->toBeNull()
        ->and($ticket->waktu_ditutup)->not->toBeNull();
});

it('mengekspor csv sesuai filter bulan', function () {
    $ticket = dashboardTicket(['waktu_laporan' => now()]);

    $response = $this->get(route('dashboard.export', ['bulan' => now()->format('Y-m')]));

    $response->assertOk();

    $csv = $response->streamedContent();

    expect($csv)
        ->toContain('sep=;')
        ->toContain('No. Tiket')
        ->toContain('Tanggal Laporan')
        ->toContain('Jenis Layanan')
        ->toContain('Kendala')
        ->toContain('Deskripsi')
        ->toContain('Lokasi')
        ->toContain('Unit')
        ->toContain('Tingkat')
        ->toContain('Status')
        ->toContain('Pelapor')
        ->toContain('Kontak')
        ->toContain('PIC Perbaikan')
        ->toContain('Catatan')
        ->toContain($ticket->nomor_tiket)
        ->toContain('Printer');
});
