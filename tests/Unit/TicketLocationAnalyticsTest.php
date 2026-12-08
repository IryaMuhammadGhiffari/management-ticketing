<?php

use App\Support\TicketLocationAnalytics;

it('mengembalikan daftar kosong untuk input kosong', function () {
    expect(TicketLocationAnalytics::titikLokasi([]))->toBe([]);
    expect(TicketLocationAnalytics::jumlahTanpaKoordinat([]))->toBe(0);
});

it('mengabaikan tiket tanpa koordinat', function () {
    $tickets = [
        ['id' => 1, 'lokasi' => 'A', 'service_label' => 'Perangkat keras', 'lat' => null, 'lng' => null],
        ['id' => 2, 'lokasi' => 'B', 'service_label' => 'Jaringan'],
        ['id' => 3, 'lokasi' => 'C', 'service_label' => 'Aplikasi', 'lat' => '', 'lng' => ''],
    ];

    expect(TicketLocationAnalytics::titikLokasi($tickets))->toBe([]);
    expect(TicketLocationAnalytics::jumlahTanpaKoordinat($tickets))->toBe(3);
});

it('mengelompokkan dua titik berdekatan menjadi satu kelompok', function () {
    $tickets = [
        ['id' => 10, 'lat' => -0.6821, 'lng' => 100.7772, 'lokasi' => 'Sawahlunto', 'service_label' => 'Printer'],
        ['id' => 11, 'lat' => -0.6818, 'lng' => 100.7774, 'lokasi' => 'Sawahlunto', 'service_label' => 'Jaringan'],
        ['id' => 12, 'lat' => -0.6823, 'lng' => 100.7769, 'lokasi' => 'Sawahlunto', 'service_label' => 'Printer'],
    ];

    $result = TicketLocationAnalytics::titikLokasi($tickets, 3);

    expect($result)->toHaveCount(1);
    expect($result[0]['count'])->toBe(3);
    expect($result[0]['key'])->toBe('-0.682:100.777');
    expect($result[0]['lat'])->toEqualWithDelta((-0.6821 + -0.6818 + -0.6823) / 3, 0.000001);
    expect($result[0]['lng'])->toEqualWithDelta((100.7772 + 100.7774 + 100.7769) / 3, 0.000001);
    expect($result[0]['lokasiTeks'])->toBe('Sawahlunto');
    expect($result[0]['topJenis'])->toBe('Printer');
    expect($result[0]['ticketIds'])->toBe([10, 11, 12]);
});

it('memisahkan dua titik yang berjauhan', function () {
    $tickets = [
        ['id' => 1, 'lat' => -0.682, 'lng' => 100.777, 'lokasi' => 'Sawahlunto', 'service_label' => 'Printer'],
        ['id' => 2, 'lat' => -2.012, 'lng' => 99.588, 'lokasi' => 'Mentawai', 'service_label' => 'Jaringan'],
    ];

    $result = TicketLocationAnalytics::titikLokasi($tickets, 3);

    expect($result)->toHaveCount(2);
    $keys = array_column($result, 'key');
    expect($keys)->toContain('-0.682:100.777');
    expect($keys)->toContain('-2.012:99.588');
});

it('mengurutkan kelompok berdasarkan count menurun', function () {
    $tickets = [
        ['id' => 1, 'lat' => -2.012, 'lng' => 99.588, 'lokasi' => 'Mentawai', 'service_label' => 'Jaringan'],
        ['id' => 2, 'lat' => -0.682, 'lng' => 100.777, 'lokasi' => 'Sawahlunto', 'service_label' => 'Printer'],
        ['id' => 3, 'lat' => -0.682, 'lng' => 100.777, 'lokasi' => 'Sawahlunto', 'service_label' => 'Printer'],
        ['id' => 4, 'lat' => -0.682, 'lng' => 100.777, 'lokasi' => 'Sawahlunto', 'service_label' => 'Aplikasi'],
        ['id' => 5, 'lat' => -1.992, 'lng' => 99.603, 'lokasi' => 'Mentawai A', 'service_label' => 'Jaringan'],
        ['id' => 6, 'lat' => -1.992, 'lng' => 99.603, 'lokasi' => 'Mentawai A', 'service_label' => 'Jaringan'],
    ];

    $result = TicketLocationAnalytics::titikLokasi($tickets, 3);

    expect(array_column($result, 'count'))->toBe([3, 2, 1]);
    expect($result[0]['lokasiTeks'])->toBe('Sawahlunto');
    expect($result[0]['topJenis'])->toBe('Printer');
});
