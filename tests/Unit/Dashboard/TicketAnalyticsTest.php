<?php

use App\Enums\DashboardStatus;
use App\Enums\Priority;
use App\Enums\PriorityLevel;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use App\Services\Dashboard\TicketAnalytics;
use Carbon\CarbonImmutable;

it('memetakan status lama ke empat status dashboard', function () {
    expect(DashboardStatus::fromTicketStatus(TicketStatus::New))->toBe(DashboardStatus::Baru)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::Triaged))->toBe(DashboardStatus::Baru)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::InProgress))->toBe(DashboardStatus::Dikerjakan)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::AwaitingApproval))->toBe(DashboardStatus::Menunggu)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::WaitingThirdParty))->toBe(DashboardStatus::Menunggu)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::AwaitingConfirmation))->toBe(DashboardStatus::Menunggu)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::Closed))->toBe(DashboardStatus::Selesai)
        ->and(DashboardStatus::fromTicketStatus(TicketStatus::Cancelled))->toBeNull();
});

it('memetakan kategori lama ke lima jenis layanan', function () {
    expect(ServiceType::fromCategory('Perangkat keras'))->toBe(ServiceType::PerangkatKeras)
        ->and(ServiceType::fromCategory('Aplikasi kiosk'))->toBe(ServiceType::Aplikasi)
        ->and(ServiceType::fromCategory('MDM'))->toBe(ServiceType::Aplikasi)
        ->and(ServiceType::fromCategory('Transaksi'))->toBe(ServiceType::Pembayaran)
        ->and(ServiceType::fromCategory('Jaringan dan M2M'))->toBe(ServiceType::Jaringan)
        ->and(ServiceType::fromCategory('Listrik'))->toBe(ServiceType::Layanan)
        ->and(ServiceType::fromCategory('Permintaan layanan'))->toBe(ServiceType::Layanan)
        ->and(ServiceType::fromCategory(null))->toBe(ServiceType::Layanan);
});

it('memetakan prioritas P1 sampai P4 ke tingkat dashboard', function () {
    expect(PriorityLevel::fromPriority(Priority::P1))->toBe(PriorityLevel::Critical)
        ->and(PriorityLevel::fromPriority(Priority::P2))->toBe(PriorityLevel::High)
        ->and(PriorityLevel::fromPriority(Priority::P3))->toBe(PriorityLevel::Medium)
        ->and(PriorityLevel::fromPriority(Priority::P4))->toBe(PriorityLevel::Low)
        ->and(PriorityLevel::fromPriority('P1'))->toBe(PriorityLevel::Critical);
});

it('menghitung ringkasan dan rata-rata waktu selesai', function () {
    $analytics = new TicketAnalytics;

    $rows = [
        [
            'status' => 'selesai',
            'reported_at' => '2026-01-01 08:00:00',
            'completed_at' => '2026-01-01 12:00:00',
        ],
        [
            'status' => 'selesai',
            'reported_at' => '2026-01-02 08:00:00',
            'completed_at' => '2026-01-03 08:00:00',
        ],
        ['status' => 'dikerjakan'],
        ['status' => 'menunggu'],
    ];

    expect($analytics->summary($rows))->toBe([
        'total' => 4,
        'open' => 2,
        'completed' => 2,
        'average_completion_hours' => 14.0,
    ]);
});

it('mengembalikan rata-rata kosong jika belum ada tiket selesai', function () {
    $analytics = new TicketAnalytics;

    expect($analytics->averageCompletionHours([
        ['status' => 'baru', 'reported_at' => '2026-01-01 08:00:00'],
        ['status' => 'selesai', 'reported_at' => '2026-01-01 08:00:00'],
    ]))->toBeNull();
});

it('menghitung kerusakan per jenis layanan', function () {
    $analytics = new TicketAnalytics;

    $result = $analytics->byServiceType([
        ['service_type' => 'perangkat_keras'],
        ['service_type' => 'perangkat_keras'],
        ['service_type' => 'aplikasi'],
        ['service_type' => 'pembayaran'],
        ['service_type' => 'jaringan'],
        ['service_type' => 'layanan'],
        ['service_type' => 'layanan'],
        ['service_type' => 'layanan'],
    ]);

    expect(collect($result)->pluck('count', 'value')->all())->toBe([
        'perangkat_keras' => 2,
        'aplikasi' => 1,
        'pembayaran' => 1,
        'jaringan' => 1,
        'layanan' => 3,
    ]);
});

it('mengambil lima kendala terbanyak secara berurutan', function () {
    $analytics = new TicketAnalytics;

    $result = $analytics->topIssues([
        ['issue' => 'Printer'],
        ['issue' => 'Printer'],
        ['issue' => 'KTP reader'],
        ['issue' => 'KTP reader'],
        ['issue' => 'KTP reader'],
        ['issue' => 'Kamera'],
        ['issue' => 'Router'],
        ['issue' => 'UPS'],
        ['issue' => 'Layar'],
        ['issue' => ''],
    ]);

    expect($result)->toHaveCount(5)
        ->and($result[0])->toBe(['issue' => 'KTP reader', 'count' => 3])
        ->and($result[1])->toBe(['issue' => 'Printer', 'count' => 2])
        ->and(collect($result)->pluck('issue')->all())->not->toContain('');
});

it('menghitung tren enam bulan berdasarkan bulan laporan', function () {
    $analytics = new TicketAnalytics;

    $result = $analytics->monthlyTrend([
        ['reported_at' => '2026-12-01 08:00:00'],
        ['reported_at' => '2026-12-15 08:00:00'],
        ['reported_at' => '2026-08-10 08:00:00'],
        ['reported_at' => '2026-06-10 08:00:00'],
        ['reported_at' => null],
    ], CarbonImmutable::parse('2026-12-20'), 6);

    expect($result)->toHaveCount(6)
        ->and($result[0]['key'])->toBe('2026-07')
        ->and($result[5]['key'])->toBe('2026-12')
        ->and(collect($result)->pluck('count', 'key')->all())->toBe([
            '2026-07' => 0,
            '2026-08' => 1,
            '2026-09' => 0,
            '2026-10' => 0,
            '2026-11' => 0,
            '2026-12' => 2,
        ]);
});
