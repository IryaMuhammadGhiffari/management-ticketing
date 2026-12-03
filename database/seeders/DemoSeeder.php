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

        $mentawai = Client::updateOrCreate(
            ['name' => 'Bapenda Kabupaten Kepulauan Mentawai'],
            [
                'regency' => 'Kepulauan Mentawai',
                'province' => 'Sumatera Barat',
                'pic_name' => 'Yohanes Siritoitet',
                'pic_phone' => '0812-6600-1001',
                'whatsapp_group_name' => 'EGZY - Bapenda Mentawai',
                'is_active' => true,
            ]
        );

        $sawahlunto = Client::updateOrCreate(
            ['name' => 'Bapenda Kota Sawahlunto'],
            [
                'regency' => 'Sawahlunto',
                'province' => 'Sumatera Barat',
                'pic_name' => 'Rina Marlina',
                'pic_phone' => '0812-6600-2002',
                'whatsapp_group_name' => 'EGZY - Bapenda Sawahlunto',
                'is_active' => true,
            ]
        );

        $this->contract($mentawai, [
            'pks_number' => 'PKS/012/EGZY-MTW/2026',
            'starts_at' => '2026-01-01',
            'ends_at' => '2026-12-31',
            'status' => 'include',
            'calculation_basis' => 'work_hours',
            'service_months' => 12,
            'media_communication' => 'Grup WhatsApp dan telepon PIC',
        ], [
            'P1' => [2, 8],
            'P2' => [4, 24],
            'P3' => [8, 48],
            'P4' => [16, 72],
        ], '08:00', '16:00');

        $this->contract($sawahlunto, [
            'pks_number' => 'PKS/027/EGZY-SWL/2026',
            'starts_at' => '2026-02-01',
            'ends_at' => '2027-01-31',
            'status' => 'subscription',
            'calculation_basis' => 'work_hours',
            'service_months' => 12,
            'media_communication' => 'Grup WhatsApp dan kunjungan mitra',
        ], [
            'P1' => [1, 6],
            'P2' => [3, 18],
            'P3' => [6, 36],
            'P4' => [12, 60],
        ], '08:00', '17:00');

        $mentawaiOffice = Location::updateOrCreate(
            ['client_id' => $mentawai->id, 'name' => 'Kantor Bapenda Mentawai'],
            [
                'address' => 'Jl. Raya Tuapejat, Tuapejat',
                'regency' => 'Kepulauan Mentawai',
                'province' => 'Sumatera Barat',
                'latitude' => -2.0333000,
                'longitude' => 99.6500000,
                'is_active' => true,
            ]
        );

        $siberut = Location::updateOrCreate(
            ['client_id' => $mentawai->id, 'name' => 'Kantor Camat Siberut Selatan'],
            [
                'address' => 'Jl. Pelabuhan Muara Siberut',
                'regency' => 'Kepulauan Mentawai',
                'province' => 'Sumatera Barat',
                'latitude' => -1.9833000,
                'longitude' => 99.2167000,
                'is_active' => true,
            ]
        );

        $tuapejatMarket = Location::updateOrCreate(
            ['client_id' => $mentawai->id, 'name' => 'Pasar Tuapejat'],
            [
                'address' => 'Jl. Pasar Tuapejat',
                'regency' => 'Kepulauan Mentawai',
                'province' => 'Sumatera Barat',
                'latitude' => -2.0189000,
                'longitude' => 99.6436000,
                'is_active' => true,
            ]
        );

        $sawahluntoOffice = Location::updateOrCreate(
            ['client_id' => $sawahlunto->id, 'name' => 'Kantor Bapenda Sawahlunto'],
            [
                'address' => 'Jl. Ahmad Yani No. 1, Sawahlunto',
                'regency' => 'Sawahlunto',
                'province' => 'Sumatera Barat',
                'latitude' => -0.6828000,
                'longitude' => 100.7783000,
                'is_active' => true,
            ]
        );

        $lembahSegar = Location::updateOrCreate(
            ['client_id' => $sawahlunto->id, 'name' => 'Kantor Camat Lembah Segar'],
            [
                'address' => 'Jl. Soekarno-Hatta, Lembah Segar',
                'regency' => 'Sawahlunto',
                'province' => 'Sumatera Barat',
                'latitude' => -0.6736000,
                'longitude' => 100.7733000,
                'is_active' => true,
            ]
        );

        $terminal = Location::updateOrCreate(
            ['client_id' => $sawahlunto->id, 'name' => 'Terminal Muaro Kalaban'],
            [
                'address' => 'Jl. Lintas Sumatera, Muaro Kalaban',
                'regency' => 'Sawahlunto',
                'province' => 'Sumatera Barat',
                'latitude' => -0.7064000,
                'longitude' => 100.7689000,
                'is_active' => true,
            ]
        );

        $units = collect([
            ['MTW-KIOSK-001', 'Kiosk 21 inci', $mentawaiOffice, '2026-01-15', '2027-01-14', 'include', '2.4.1'],
            ['MTW-KIOSK-002', 'Kiosk 21 inci', $siberut, '2026-02-01', '2027-01-31', 'include', '2.4.1'],
            ['MTW-KIOSK-003', 'Kiosk 21 inci', $tuapejatMarket, '2026-03-10', '2027-03-09', 'include', '2.4.0'],
            ['SWL-KIOSK-001', 'Kiosk 21 inci', $sawahluntoOffice, '2026-02-01', '2027-01-31', 'subscription', '2.4.1'],
            ['SWL-KIOSK-002', 'Kiosk 21 inci', $lembahSegar, '2026-03-01', '2027-02-28', 'subscription', '2.4.1'],
            ['SWL-KIOSK-003', 'Kiosk 21 inci', $terminal, '2026-04-01', '2027-03-31', 'subscription', '2.3.8'],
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

        $tickets = [
            [
                'nomor' => 'TKT-2612-0001',
                'unit' => 'MTW-KIOSK-001',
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
                'unit' => 'SWL-KIOSK-002',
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
                'unit' => 'MTW-KIOSK-003',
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
                'unit' => 'SWL-KIOSK-001',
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
                'unit' => 'MTW-KIOSK-002',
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
                'unit' => 'SWL-KIOSK-002',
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
                'unit' => 'MTW-KIOSK-001',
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
                'unit' => 'SWL-KIOSK-003',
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
                'unit' => 'MTW-KIOSK-003',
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
                'unit' => 'SWL-KIOSK-001',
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
                'unit' => 'MTW-KIOSK-002',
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
                'unit' => 'SWL-KIOSK-002',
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
                'unit' => 'MTW-KIOSK-001',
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
                'unit' => 'SWL-KIOSK-003',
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

            $ticket = activity()->withoutLogs(fn (): Ticket => Ticket::updateOrCreate(
                ['nomor_tiket' => $data['nomor']],
                [
                    'unit_id' => $unit->id,
                    'deskripsi' => $data['description'],
                    'waktu_laporan' => $data['reported'],
                    'waktu_input' => $data['reported']->copy()->addMinutes(8),
                    'pelapor_nama' => $data['reporter'],
                    'pelapor_kontak' => $data['unit'] === 'MTW-KIOSK-001' ? '0812-6600-1001' : '0812-6600-2002',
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

        $this->command?->info('Data demo dimuat: 2 klien, 2 kontrak, 6 unit, 14 tiket.');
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
