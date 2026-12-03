<?php

namespace Database\Seeders;

use App\Enums\ResponsibleParty;
use App\Enums\SlaTreatment;
use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Kategori awal dari BRD Bagian 5.
 *
 * Pengelolaan kategori (MD-06) berprioritas Should, jadi di MVP data ini
 * di-seed dan tidak dibuatkan CRUD.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Perangkat keras', 'KTP reader'],
            ['Perangkat keras', 'Printer'],
            ['Perangkat keras', 'Barcode scanner'],
            ['Perangkat keras', 'Contactless card reader'],
            ['Perangkat keras', 'Kamera'],
            ['Perangkat keras', 'Layar/sentuh'],
            ['Perangkat keras', 'UPS'],
            ['Perangkat keras', 'Router'],
            ['Perangkat keras', 'Terminal PDU'],
            ['MDM', 'Un-enroll'],
            ['MDM', 'Aplikasi gagal di-update'],
            ['MDM', 'Perangkat tidak terpantau'],
            ['Jaringan dan M2M', 'Kartu SIM/kuota M2M'],
            ['Jaringan dan M2M', 'Mobile router'],
            ['Jaringan dan M2M', 'Kabel LAN'],
            ['Aplikasi kiosk', 'Error'],
            ['Aplikasi kiosk', 'Hang'],
            ['Aplikasi kiosk', 'Tampilan tidak sesuai'],
            ['Transaksi', 'Gagal bayar'],
            ['Transaksi', 'Gangguan host Bank Nagari'],
            ['Transaksi', 'ERI Korlantas'],
            ['Transaksi', 'Jasa Raharja'],
            ['Listrik', 'Padam'],
            ['Listrik', 'Instalasi listrik lokasi'],
            ['Penggunaan / non-teknis', 'Salah pakai'],
            ['Penggunaan / non-teknis', 'Kerusakan fisik atau vandalisme'],
            ['Permintaan layanan', 'Pelatihan operator'],
            ['Permintaan layanan', 'Pindah lokasi'],
            ['Permintaan layanan', 'Perubahan tampilan'],
        ];

        foreach ($categories as [$name, $subcategory]) {
            $thirdParty = in_array($name, ['Transaksi', 'Listrik'], true);
            $isRequest = $name === 'Permintaan layanan';
            $isNonTechnical = $name === 'Penggunaan / non-teknis';

            Category::firstOrCreate(
                ['name' => $name, 'subcategory' => $subcategory],
                [
                    'responsible_party' => match (true) {
                        $thirdParty => ResponsibleParty::ThirdParty,
                        $isNonTechnical => ResponsibleParty::Bapenda,
                        default => ResponsibleParty::Egzy,
                    },
                    'sla_treatment' => match (true) {
                        $thirdParty => SlaTreatment::PauseWithEvidence,
                        $isRequest => SlaTreatment::NotCounted,
                        $isNonTechnical => SlaTreatment::DirectorDecision,
                        default => SlaTreatment::Running,
                    },
                    'is_active' => true,
                ]
            );
        }
    }
}
