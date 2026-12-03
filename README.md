# EGZY Ticket Management System (TMS)

Sistem tiket untuk keluhan kiosk pasca-BAST. Pilot: **Bapenda Kabupaten Kepulauan Mentawai** dan **Bapenda Kota Sawahlunto**.

Dokumen sumber kebenaran ada di folder [`docs/`](docs). Ringkasan:

- [`03-BRD`](docs/03-BRD-EGZY-Ticket-Management-System.md) — kebutuhan bisnis
- [`04-Model Data`](docs/04-Spesifikasi-Model-Data-dan-Status-TMS-EGZY.md) — model data, status, dan matriks akses
- [`05-FRS`](docs/05-FRS-User-Story-dan-Kriteria-Penerimaan-MVP-EGZY-TMS.md) — user story dan kriteria penerimaan
- [`06-Backlog`](docs/06-Backlog-MVP-MoSCoW-dan-Draf-CLAUDE-md-TMS-EGZY.md) — prioritas MoSCoW
- [`07-UAT`](docs/07-Skenario-UAT-dan-Kriteria-Go-Live-TMS-EGZY.md) — skenario UAT
- [`08-Pertanyaan Terbuka`](docs/08-Daftar-Pertanyaan-Terbuka-TMS-EGZY.md) — daftar pertanyaan yang belum diputuskan
- [`KEPUTUSAN.md`](docs/KEPUTUSAN.md) — keputusan sementara dan TODO
- [`KONFLIK.md`](docs/KONFLIK.md) — catatan konflik antar dokumen
- [`PELACAKAN-BRD-STORY.md`](docs/PELACAKAN-BRD-STORY.md) — pelacakan BRD → story

## Demo

Panduan presentasi, akun demo, dan tangkapan layar ada di **[`docs/DEMO.md`](docs/DEMO.md)**. Data demo dibuat oleh `Database\Seeders\DemoSeeder` dan seluruhnya fiktif.

```powershell
php artisan migrate:fresh --seed --force
php artisan db:seed --class=DemoSeeder --force
php artisan serve
```

> Jika `php artisan serve` tidak membuka port di lingkungan ini, jalankan server dari folder `public` seperti pada [`docs/DEMO.md`](docs/DEMO.md).

## Teknologi

- PHP 8.3, Laravel 12
- Filament 4 (panel admin)
- PostgreSQL 17 untuk pengembangan; SQLite untuk pengujian
- Pest 3 + PHPUnit 11
- Spatie Laravel Permission dan Activity Log
- DomPDF (laporan, sprint berikutnya)

## Menjalankan pengujian

```powershell
vendor\bin\pest
vendor\bin\pint --test
```

## Cakupan saat ini

Sudah tersedia:

- Master data: klien, kontrak, lokasi, unit, kategori, mitra.
- Tiga peran: Admin, Helpdesk, Direktur, dengan policy sesuai dok 04 Bagian 5.
- Tiket: daftar, detail, pencarian, filter, larangan hapus.
- Audit trail tiket yang tidak bisa diubah atau dihapus.
- Dashboard ringkasan tiket (RP-01 versi awal).
- Layanan perhitungan SLA berbasis jam kerja dan kalender.

Belum tersedia (sprint berikutnya):

- Form pencatatan tiket dan mesin transisi status di antarmuka.
- Penghitung SLA berjalan dan daftar tiket mendekati/melewati SLA.
- Integrasi WhatsApp (baru antarmuka `WhatsAppGateway` dengan implementasi palsu).
- Laporan SLA bulanan PDF.
