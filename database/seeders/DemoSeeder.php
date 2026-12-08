<?php

namespace Database\Seeders;

use App\Enums\HandlingType;
use App\Enums\Priority;
use App\Enums\ResponsibleParty;
use App\Enums\ServiceStatus;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractHoliday;
use App\Models\ContractSlaTarget;
use App\Models\ContractWorkHour;
use App\Models\Location;
use App\Models\Partner;
use App\Models\Ticket;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data simulasi untuk presentasi/demo lokal.
 *
 * Bukan bagian dari data produksi. Jalankan hanya di lingkungan lokal:
 * `php artisan db:seed --class=DemoSeeder`.
 *
 * Nama klien, PIC, nomor kontrak, dan nomor seri di bawah adalah fiktif.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            $this->command?->warn('ADMIN_PASSWORD kosong; data demo tidak dibuat.');

            return;
        }

        $helpdesk = User::updateOrCreate(
            ['email' => 'helpdesk@egzy.local'],
            ['name' => 'Rahmat Hidayat', 'password' => $password]
        );
        $helpdesk->syncRoles(['helpdesk']);

        $director = User::updateOrCreate(
            ['email' => 'direktur@egzy.local'],
            ['name' => 'Direktur EGZY', 'password' => $password]
        );
        $director->syncRoles(['director']);

        $clients = collect([
            ['name' => 'Bapenda Kabupaten Sleman', 'regency' => 'Sleman', 'province' => 'DI Yogyakarta', 'pic' => 'PIC Sleman', 'phone' => '0812-0000-0145', 'group' => 'EGZY - Bapenda Sleman'],
            ['name' => 'Bapenda Kota Sukabumi', 'regency' => 'Sukabumi', 'province' => 'Jawa Barat', 'pic' => 'PIC Sukabumi', 'phone' => '0812-0000-0117', 'group' => 'EGZY - Bapenda Sukabumi'],
            ['name' => 'Bapenda Sumatera Barat', 'regency' => 'Padang', 'province' => 'Sumatera Barat', 'pic' => 'PIC Sumbar', 'phone' => '0812-0000-0101', 'group' => 'EGZY - Bapenda Sumbar'],
            ['name' => 'Dinas Pendapatan Kota Surabaya', 'regency' => 'Surabaya', 'province' => 'Jawa Timur', 'pic' => 'PIC Surabaya', 'phone' => '0812-0000-0132', 'group' => 'EGZY - Dispenda Surabaya'],
            ['name' => 'SAMSAT Kota Makassar', 'regency' => 'Makassar', 'province' => 'Sulawesi Selatan', 'pic' => 'PIC Makassar', 'phone' => '0812-0000-0153', 'group' => 'EGZY - SAMSAT Makassar'],
            ['name' => 'UPTD SAMSAT Kota Bandung', 'regency' => 'Bandung', 'province' => 'Jawa Barat', 'pic' => 'PIC Bandung', 'phone' => '0812-0000-0124', 'group' => 'EGZY - SAMSAT Bandung'],
        ])->map(function (array $c): Client {
            return Client::updateOrCreate(
                ['name' => $c['name']],
                [
                    'regency' => $c['regency'],
                    'province' => $c['province'],
                    'pic_name' => $c['pic'],
                    'pic_phone' => $c['phone'],
                    'whatsapp_group_name' => $c['group'],
                    'is_active' => true,
                ]
            );
        })->values();

        $this->contract($clients[0], [
            'pks_number' => 'PKS/0145/EGZY-SLM/2026',
            'starts_at' => '2026-01-01',
            'ends_at' => '2026-12-31',
            'status' => 'include',
            'calculation_basis' => 'work_hours',
            'service_months' => 12,
            'media_communication' => 'Grup WhatsApp dan telepon PIC',
        ], ['P1' => [2, 8], 'P2' => [4, 24], 'P3' => [8, 48], 'P4' => [16, 72]], '08:00', '16:00');

        $this->contract($clients[1], [
            'pks_number' => 'PKS/0117/EGZY-SKB/2026',
            'starts_at' => '2026-02-01',
            'ends_at' => '2027-01-31',
            'status' => 'subscription',
            'calculation_basis' => 'work_hours',
            'service_months' => 12,
            'media_communication' => 'Grup WhatsApp dan kunjungan mitra',
        ], ['P1' => [1, 6], 'P2' => [3, 18], 'P3' => [6, 36], 'P4' => [12, 60]], '08:00', '17:00');

        $locations = collect([
            [$clients[0], 'Bapenda Kabupaten Sleman', 'Sleman', 'DI Yogyakarta', -7.716165, 110.355403],
            [$clients[1], 'Bapenda Kota Sukabumi', 'Sukabumi', 'Jawa Barat', -6.927736, 106.929924],
            [$clients[2], 'Bapenda Sumatera Barat', 'Padang', 'Sumatera Barat', -0.947083, 100.417181],
            [$clients[3], 'Dinas Pendapatan Kota Surabaya', 'Surabaya', 'Jawa Timur', -7.257472, 112.752088],
            [$clients[4], 'SAMSAT Kota Makassar', 'Makassar', 'Sulawesi Selatan', -5.147665, 119.432732],
            [$clients[5], 'UPTD SAMSAT Kota Bandung', 'Bandung', 'Jawa Barat', -6.917464, 107.619125],
        ])->map(function (array $row): Location {
            [$client, $name, $regency, $province, $lat, $lng] = $row;

            return Location::updateOrCreate(
                ['client_id' => $client->id, 'name' => $name],
                [
                    'address' => $name,
                    'regency' => $regency,
                    'province' => $province,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'is_active' => true,
                ]
            );
        })->values();

        $units = collect([
            ['EGZ-KSK-0145', 'Kiosk 21 inci', $locations[0], '2026-01-15', '2027-01-14', 'include', '2.4.1'],
            ['EGZ-KSK-0117', 'Kiosk 21 inci', $locations[1], '2026-02-01', '2027-01-31', 'subscription', '2.4.1'],
            ['EGZ-KSK-0101', 'Kiosk 21 inci', $locations[2], '2026-03-10', '2027-03-09', 'include', '2.4.0'],
            ['EGZ-KSK-0132', 'Kiosk 21 inci', $locations[3], '2026-02-01', '2027-01-31', 'subscription', '2.4.1'],
            ['EGZ-KSK-0153', 'Kiosk 21 inci', $locations[4], '2026-03-01', '2027-02-28', 'subscription', '2.4.1'],
            ['EGZ-KSK-0124', 'Kiosk 21 inci', $locations[5], '2026-04-01', '2027-03-31', 'subscription', '2.3.8'],
        ])->mapWithKeys(function (array $row): array {
            [$serial, $type, $location, $bast, $end, $status, $version] = $row;
            $unit = Unit::updateOrCreate(
                ['serial_number' => $serial],
                [
                    'type' => $type,
                    'location_id' => $location->id,
                    'bast_date' => $bast,
                    'service_end_date' => $end,
                    'service_status' => $status === 'include' ? ServiceStatus::Include : ServiceStatus::Subscription,
                    'app_version' => $version,
                    'mdm_id' => 'MDM-'.$serial,
                    'is_active' => true,
                ]
            );

            return [$serial => $unit];
        });

        Partner::updateOrCreate(
            ['name' => 'PT Mitra Digital Sumbar'],
            [
                'regency' => 'Padang',
                'pic_name' => 'Andi Pratama',
                'pic_phone' => '0813-7000-3003',
                'has_written_permission' => true,
                'is_active' => true,
            ]
        );

        Partner::updateOrCreate(
            ['name' => 'CV Teknisi Lokal Mentawai'],
            [
                'regency' => 'Kepulauan Mentawai',
                'pic_name' => 'Beni Saogo',
                'pic_phone' => '0813-7000-4004',
                'has_written_permission' => false,
                'is_active' => true,
            ]
        );

        $categories = Category::query()
            ->get()
            ->keyBy(fn (Category $category) => $category->name.'|'.$category->subcategory);

        // TODO-KEPUTUSAN: koordinat hanya contoh.
        $coords = [
            'TKT-2612-0001' => ['lat' => -0.6821, 'lng' => 100.7772, 'akurasi_m' => 18.0],
            'TKT-2612-0002' => ['lat' => -0.6818, 'lng' => 100.7775, 'akurasi_m' => 25.0],
            'TKT-2612-0003' => ['lat' => -0.6823, 'lng' => 100.7769, 'akurasi_m' => 12.0],
            'TKT-2612-0004' => ['lat' => -0.6819, 'lng' => 100.7771, 'akurasi_m' => 30.0],
            'TKT-2612-0005' => ['lat' => -1.9922, 'lng' => 99.6031, 'akurasi_m' => 20.0],
            'TKT-2612-0006' => ['lat' => -1.9918, 'lng' => 99.6028, 'akurasi_m' => 15.0],
            'TKT-2612-0007' => ['lat' => -1.9925, 'lng' => 99.6034, 'akurasi_m' => 22.0],
            'TKT-2612-0008' => ['lat' => -0.6751, 'lng' => 100.7842, 'akurasi_m' => 10.0],
            'TKT-2612-0009' => ['lat' => -0.6748, 'lng' => 100.7839, 'akurasi_m' => 14.0],
            'TKT-2612-0010' => ['lat' => -2.0121, 'lng' => 99.5882, 'akurasi_m' => 35.0],
            'TKT-2612-0011' => ['lat' => -0.6892, 'lng' => 100.7711, 'akurasi_m' => 28.0],
            'TKT-2612-0012' => ['lat' => -1.9783, 'lng' => 99.6212, 'akurasi_m' => 16.0],
            // TKT-2612-0013, TKT-2612-0014: tanpa koordinat.
        ];

        $tickets = [
            [
                'nomor' => 'TKT-2612-0001',
                'unit' => 'EGZ-KSK-0145',
                'category' => 'Perangkat keras|KTP reader',
                'priority' => Priority::P1,
                'status' => TicketStatus::InProgress,
                'reported' => now()->subHours(6),
                'responded' => now()->subHours(4),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Yohanes Siritoitet',
                'description' => 'Warga tidak bisa merekam KTP. Kiosk menampilkan pesan "KTP reader tidak terdeteksi" sejak pagi.',
                'cause' => 'Driver KTP reader perlu dimuat ulang',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0002',
                'unit' => 'EGZ-KSK-0117',
                'category' => 'Perangkat keras|Printer',
                'priority' => Priority::P2,
                'status' => TicketStatus::WaitingThirdParty,
                'reported' => now()->subDay(),
                'responded' => now()->subDay()->addHours(2),
                'handling' => HandlingType::PartnerVisit,
                'reporter' => 'Rina Marlina',
                'description' => 'Printer struk macet dan kertas sobek. Sudah dicoba bersihkan, tetap macet.',
                'cause' => 'Roller printer aus, menunggu penggantian dari vendor',
                'responsible' => ResponsibleParty::ThirdParty,
            ],
            [
                'nomor' => 'TKT-2612-0003',
                'unit' => 'EGZ-KSK-0101',
                'category' => 'Aplikasi kiosk|Hang',
                'priority' => Priority::P2,
                'status' => TicketStatus::New,
                'reported' => now()->subHours(3),
                'reporter' => 'Petugas Pasar Tuapejat',
                'description' => 'Aplikasi kiosk berhenti di layar awal setelah update. Perangkat perlu restart manual.',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0004',
                'unit' => 'EGZ-KSK-0132',
                'category' => 'Transaksi|Gangguan host Bank Nagari',
                'priority' => Priority::P1,
                'status' => TicketStatus::WaitingThirdParty,
                'reported' => now()->subDays(2),
                'responded' => now()->subDays(2)->addHour(),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Rina Marlina',
                'description' => 'Pembayaran gagal dengan pesan "host tidak merespons". Beberapa wajib pajak menunggu.',
                'cause' => 'Gangguan koneksi host Bank Nagari',
                'responsible' => ResponsibleParty::ThirdParty,
            ],
            [
                'nomor' => 'TKT-2612-0005',
                'unit' => 'EGZ-KSK-0153',
                'category' => 'Jaringan dan M2M|Mobile router',
                'priority' => Priority::P1,
                'status' => TicketStatus::Closed,
                'reported' => now()->subDays(2),
                'responded' => now()->subDays(2)->addHour(),
                'finished' => now()->subDays(2)->addHours(5),
                'closed' => now()->subDays(2)->addHours(6),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Yohanes Siritoitet',
                'description' => 'Kiosk offline total. Router tidak mendapat IP address.',
                'cause' => 'Kuota kartu SIM M2M habis',
                'responsible' => ResponsibleParty::ThirdParty,
            ],
            [
                'nomor' => 'TKT-2612-0006',
                'unit' => 'EGZ-KSK-0117',
                'category' => 'Perangkat keras|Layar/sentuh',
                'priority' => Priority::P3,
                'status' => TicketStatus::Closed,
                'reported' => now()->subDays(3),
                'responded' => now()->subDays(3)->addHours(3),
                'finished' => now()->subDays(2),
                'closed' => now()->subDays(2)->addHours(2),
                'handling' => HandlingType::PartnerVisit,
                'reporter' => 'Rina Marlina',
                'description' => 'Sentuhan pada sudut kanan bawah tidak merespons.',
                'cause' => 'Kalibrasi ulang layar',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0007',
                'unit' => 'EGZ-KSK-0145',
                'category' => 'Permintaan layanan|Pelatihan operator',
                'priority' => Priority::P4,
                'status' => TicketStatus::Cancelled,
                'reported' => now()->subDays(5),
                'reporter' => 'Yohanes Siritoitet',
                'description' => 'Permintaan pelatihan operator baru untuk petugas loket.',
                'cause' => 'Dijadwalkan ulang ke Januari 2027',
                'responsible' => ResponsibleParty::Bapenda,
                'cancel_reason' => 'Dibatalkan karena jadwal pelatihan dipindahkan ke Januari 2027.',
            ],
            [
                'nomor' => 'TKT-2612-0008',
                'unit' => 'EGZ-KSK-0124',
                'category' => 'MDM|Un-enroll',
                'priority' => Priority::P2,
                'status' => TicketStatus::Triaged,
                'reported' => now()->subHours(8),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Petugas Terminal Muaro Kalaban',
                'description' => 'Perangkat tidak lagi muncul di konsol MDM setelah reset pabrik.',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0009',
                'unit' => 'EGZ-KSK-0101',
                'category' => 'Perangkat keras|Barcode scanner',
                'priority' => Priority::P3,
                'status' => TicketStatus::AwaitingConfirmation,
                'reported' => now()->subDays(2),
                'responded' => now()->subDays(2)->addHours(4),
                'finished' => now()->subDay(),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Petugas Pasar Tuapejat',
                'description' => 'Barcode scanner tidak membaca kode pada dokumen pajak.',
                'cause' => 'Konfigurasi mode scanner diubah ke keyboard wedge',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0010',
                'unit' => 'EGZ-KSK-0132',
                'category' => 'Perangkat keras|UPS',
                'priority' => Priority::P3,
                'status' => TicketStatus::AwaitingApproval,
                'reported' => now()->subDays(4),
                'responded' => now()->subDays(4)->addHours(2),
                'handling' => HandlingType::PartnerVisit,
                'reporter' => 'Rina Marlina',
                'description' => 'UPS berbunyi terus walau listrik normal. Perlu penggantian baterai.',
                'cause' => 'Baterai UPS sudah lemah',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0011',
                'unit' => 'EGZ-KSK-0153',
                'category' => 'Jaringan dan M2M|Kabel LAN',
                'priority' => Priority::P4,
                'status' => TicketStatus::Closed,
                'reported' => now()->subDays(14),
                'responded' => now()->subDays(14)->addHours(3),
                'finished' => now()->subDays(14)->addHours(6),
                'closed' => now()->subDays(13),
                'handling' => HandlingType::PartnerVisit,
                'reporter' => 'Yohanes Siritoitet',
                'description' => 'Koneksi jaringan putus-putus karena kabel LAN longgar.',
                'cause' => 'Konektor kabel LAN diganti',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0012',
                'unit' => 'EGZ-KSK-0117',
                'category' => 'Perangkat keras|Kamera',
                'priority' => Priority::P2,
                'status' => TicketStatus::New,
                'reported' => now()->subMinutes(45),
                'reporter' => 'Rina Marlina',
                'description' => 'Hasil foto wajib pajak buram. Lensa kamera tampak berdebu.',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0013',
                'unit' => 'EGZ-KSK-0145',
                'category' => 'Perangkat keras|Contactless card reader',
                'priority' => Priority::P2,
                'status' => TicketStatus::InProgress,
                'reported' => now()->subDay(),
                'responded' => now()->subDay()->addHours(2),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Yohanes Siritoitet',
                'description' => 'Kartu tidak terbaca saat ditempel. Indikator lampu reader tidak menyala.',
                'cause' => 'Port USB reader bermasalah',
                'responsible' => ResponsibleParty::Egzy,
            ],
            [
                'nomor' => 'TKT-2612-0014',
                'unit' => 'EGZ-KSK-0124',
                'category' => 'Aplikasi kiosk|Tampilan tidak sesuai',
                'priority' => Priority::P3,
                'status' => TicketStatus::Closed,
                'reported' => now()->subDays(20),
                'responded' => now()->subDays(20)->addHours(4),
                'finished' => now()->subDays(18),
                'closed' => now()->subDays(18)->addHours(3),
                'handling' => HandlingType::RemoteMdm,
                'reporter' => 'Petugas Terminal Muaro Kalaban',
                'description' => 'Tulisan pada tombol layar keluar dari bingkai setelah update aplikasi.',
                'cause' => 'Cache tampilan lama perlu dibersihkan',
                'responsible' => ResponsibleParty::Egzy,
            ],
        ];

        foreach ($tickets as $data) {
            $unit = $units[$data['unit']];
            $category = $categories[$data['category']] ?? null;

            $coord = $coords[$data['nomor']] ?? null;

            $ticket = activity()->withoutLogs(fn (): Ticket => Ticket::updateOrCreate(
                ['nomor_tiket' => $data['nomor']],
                [
                    'unit_id' => $unit->id,
                    'deskripsi' => $data['description'],
                    'waktu_laporan' => $data['reported'],
                    'waktu_input' => $data['reported']->copy()->addMinutes(8),
                    'pelapor_nama' => $data['reporter'],
                    'pelapor_kontak' => $data['unit'] === 'EGZ-KSK-0145' ? '0812-6600-1001' : '0812-6600-2002',
                    'jalur' => 'lengkap',
                    'kategori_id' => $category?->id,
                    'penyebab' => $data['cause'] ?? null,
                    'pihak_penyebab' => $data['responsible'],
                    'prioritas' => $data['priority'],
                    'status' => $data['status'],
                    'status_penanganan' => $data['handling'] ?? null,
                    'penanggung_jawab_id' => $data['status'] === TicketStatus::New ? null : $helpdesk->id,
                    'sumber' => 'whatsapp_manual',
                    'dalam_masa_layanan' => true,
                    'dihitung_sla' => $data['status'] !== TicketStatus::Cancelled,
                    'waktu_respons_awal' => $data['responded'] ?? null,
                    'waktu_selesai' => $data['finished'] ?? null,
                    'waktu_ditutup' => $data['closed'] ?? null,
                    'alasan_pembatalan' => $data['cancel_reason'] ?? null,
                    'jumlah_reopen' => 0,
                    'lat' => $coord['lat'] ?? null,
                    'lng' => $coord['lng'] ?? null,
                    'akurasi_m' => $coord['akurasi_m'] ?? null,
                ]
            ));

            $ticket->forceFill(['created_at' => $data['reported']])->saveQuietly();

            DB::table(config('activitylog.table_name'))
                ->where('subject_type', Ticket::class)
                ->where('subject_id', $ticket->id)
                ->delete();

            $this->logCreated($ticket, $helpdesk, $data['reported']->copy()->addMinutes(8));

            $sequence = match ($data['status']) {
                TicketStatus::New => [],
                TicketStatus::Triaged => [TicketStatus::Triaged],
                TicketStatus::AwaitingApproval => [TicketStatus::Triaged, TicketStatus::AwaitingApproval],
                TicketStatus::InProgress => [TicketStatus::Triaged, TicketStatus::InProgress],
                TicketStatus::WaitingThirdParty => [TicketStatus::Triaged, TicketStatus::InProgress, TicketStatus::WaitingThirdParty],
                TicketStatus::AwaitingConfirmation => [TicketStatus::Triaged, TicketStatus::InProgress, TicketStatus::AwaitingConfirmation],
                TicketStatus::Closed => [TicketStatus::Triaged, TicketStatus::InProgress, TicketStatus::AwaitingConfirmation, TicketStatus::Closed],
                TicketStatus::Cancelled => [TicketStatus::Cancelled],
            };

            $start = $data['reported']->copy();
            $end = $data['closed'] ?? $data['finished'] ?? $data['responded'] ?? now();

            if ($end->lessThanOrEqualTo($start)) {
                $end = $start->copy()->addHours(1);
            }

            $gap = (int) $start->diffInSeconds($end) / max(1, count($sequence));
            $from = TicketStatus::New;

            foreach ($sequence as $index => $to) {
                $at = $start->copy()->addSeconds((int) round($gap * ($index + 1)));

                $this->logStatus($ticket, $helpdesk, $from->value, $to->value, $at);

                $from = $to;
            }
        }

        $this->command?->info('Data demo dimuat: 6 klien, 2 kontrak, 6 unit, 14 tiket.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, array{0: int|float, 1: int|float}>  $targets
     */
    private function contract(Client $client, array $attributes, array $targets, string $start, string $end): Contract
    {
        $contract = Contract::updateOrCreate(
            ['client_id' => $client->id, 'pks_number' => $attributes['pks_number']],
            $attributes
        );

        foreach ($targets as $priority => [$response, $resolution]) {
            ContractSlaTarget::updateOrCreate(
                ['contract_id' => $contract->id, 'priority' => $priority],
                [
                    'response_work_hours' => $response,
                    'internal_resolution_work_hours' => $resolution,
                ]
            );
        }

        foreach ([1, 2, 3, 4, 5] as $day) {
            ContractWorkHour::updateOrCreate(
                ['contract_id' => $contract->id, 'day_of_week' => $day, 'start_time' => $start],
                ['end_time' => $end]
            );
        }

        ContractWorkHour::updateOrCreate(
            ['contract_id' => $contract->id, 'day_of_week' => 6, 'start_time' => '08:00'],
            ['end_time' => '12:00']
        );

        foreach ([
            ['2026-08-17', 'Hari Kemerdekaan RI'],
            ['2026-12-25', 'Hari Raya Natal'],
            ['2027-01-01', 'Tahun Baru'],
        ] as [$date, $description]) {
            ContractHoliday::updateOrCreate(
                ['contract_id' => $contract->id, 'date' => $date],
                ['description' => $description]
            );
        }

        return $contract;
    }

    private function logCreated(Ticket $ticket, User $user, mixed $at): void
    {
        $activity = activity('tiket')
            ->performedOn($ticket)
            ->causedBy($user)
            ->event('created')
            ->withProperties([
                'old' => [],
                'attributes' => [
                    'nomor_tiket' => $ticket->nomor_tiket,
                    'pelapor_nama' => $ticket->pelapor_nama,
                    'prioritas' => $ticket->prioritas?->value,
                    'status' => TicketStatus::New->value,
                ],
            ])
            ->log('Tiket dibuat');

        $this->setActivityTime($activity, $at);
    }

    private function logStatus(Ticket $ticket, User $user, string $from, string $to, mixed $at): void
    {
        $activity = activity('tiket')
            ->performedOn($ticket)
            ->causedBy($user)
            ->event('status_changed')
            ->withProperties([
                'old' => ['status' => $from],
                'attributes' => ['status' => $to],
            ])
            ->log('Status tiket diubah');

        $this->setActivityTime($activity, $at);
    }

    private function setActivityTime(mixed $activity, mixed $at): void
    {
        DB::table(config('activitylog.table_name'))
            ->where('id', $activity->id)
            ->update(['created_at' => $at]);
    }
}
