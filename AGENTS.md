# AGENTS.md – TMS EGZY

## Tujuan

Ticket Management System untuk keluhan kiosk EGZY setelah BAST. Pengguna yang login:
helpdesk (1 orang), Direktur, dan Admin. Klien (Bapenda), pimpinan Bapenda, dan mitra
lapangan TIDAK login; mereka berkomunikasi lewat WhatsApp.

Pilot: Kab. Kepulauan Mentawai dan Kota Sawahlunto.

## Dokumen acuan (baca sebelum mengerjakan story)

Urutan otoritas jika dokumen bertentangan:

1. `docs/03-BRD-EGZY-Ticket-Management-System.md` (v0.4) – kebutuhan bisnis
2. `docs/04-Spesifikasi-Model-Data-dan-Status-TMS-EGZY.md` – model data, status, SLA, hak akses
3. `docs/05-FRS-User-Story-dan-Kriteria-Penerimaan-MVP-EGZY-TMS.md` – user story & acceptance criteria
4. `docs/06-Backlog-MVP-MoSCoW-dan-Draf-CLAUDE-md-TMS-EGZY.md` – urutan sprint
5. `docs/07-Skenario-UAT-dan-Kriteria-Go-Live-TMS-EGZY.md` – pengujian

Catatan konflik ada di `docs/KONFLIK.md`. Pertanyaan terbuka dan default sementara ada di
`docs/KEPUTUSAN.md`. Jika dokumen ambigu, TANYA, jangan menebak.

## Stack (aktual)

- Laravel 12 (bukan 11; Laravel 11 sudah EOL dan diblokir advisory — lihat `docs/KEPUTUSAN.md`)
- PHP 8.3, PostgreSQL
- Livewire + Filament 4
- spatie/laravel-permission, spatie/laravel-activitylog
- barryvdh/laravel-dompdf
- Leaflet (peta)
- Pest 3 (tes)
- Docker Compose (ditambahkan terpisah)

Kode dan data milik PT EGZY Nusantara Solusi.

## Aturan domain yang tidak boleh dilanggar

1. Titik awal SLA = `waktu_laporan` (waktu pesan WhatsApp diterima), bukan waktu input.
2. SLA kontrak hanya satu angka: respons awal (Sumbar: 2 jam kerja). Waktu pemulihan adalah
   metrik. Jangan menampilkan target penyelesaian internal ke klien.
3. Hanya DUA status yang menjeda SLA: `Menunggu pihak ketiga` (wajib bukti) dan
   `Selesai – menunggu konfirmasi`. `Menunggu persetujuan` Direktur dan keterlambatan mitra
   TIDAK menjeda.
4. Jam kerja, hari libur, dan angka SLA dibaca dari data Kontrak. Jangan hardcode.
5. Status hanya berpindah lewat 14 transisi di FRS. Selain itu ditolak sistem. Semua transisi
   melewati satu service: `TicketStatusService`.
6. Tiket tidak pernah dihapus, hanya dibatalkan dengan alasan. Riwayat status dan audit log
   bersifat tambah-saja (append-only).
7. Satu tiket menunjuk satu unit. Klien, lokasi, kontrak turun dari unit.
8. Tutup tiket hanya jika kategori, penyebab, `pihak_penyebab`, dan konfirmasi PIC terisi.
9. JANGAN simpan data wajib pajak (NIK, nama WP, plat, nomor, nominal, transaksi). Dari MDM
   hanya metadata perangkat.
10. Angka bertanda `[x]` di dokumen belum diputuskan. Jangan isi sendiri; jadikan konfigurasi
    dan tanyakan. Sementara pakai default di `docs/KEPUTUSAN.md` dengan tanda `TODO-KEPUTUSAN`.
11. WhatsApp lewat interface `WhatsAppGateway`; MVP hanya template siap salin, tidak kirim
    otomatis. Implementasi fake dulu, jangan pilih penyedia.
12. Hanya 36 kebutuhan Must. Jangan membangun Should/Could.

## Yang tidak boleh dilakukan

- Menyalin kode berlisensi GPL/AGPL (GLPI, Zammad, FreeScout, osTicket).
- Menaruh kredensial, kunci API, atau data klien di repositori. Pakai variabel lingkungan.
- Mengirim pesan WhatsApp otomatis di MVP.
- Mengerjakan story Should atau Could sebelum semua Must selesai.
- Mengubah transisi status, perhitungan SLA, atau model data tanpa pembaruan dokumen oleh BA.
- Menulis teks untuk klien yang memosisikan EGZY selain sebagai PIHAK KEDUA (pelaksana).

## Cara kerja per story

1. Ambil satu story dari `docs/06` sesuai urutan sprint.
2. Tulis tes dari kriteria penerimaan di `docs/05` lebih dulu (Pest).
3. Implementasikan sampai tes lulus.
4. Jalankan seluruh tes dan Pint.
5. Perbarui tabel pelacakan BRD → story.
6. Commit kecil: `feat(TMS-XXX): ringkasan`.
7. Berhenti dan laporkan: selesai apa, tes apa yang lulus, keputusan apa yang tertahan.

## Tes yang wajib ada

- Perhitungan SLA: contoh jam kerja 08.00–16.00, laporan Jumat 15.30, balasan Senin 09.00
  menghasilkan 1,5 jam kerja. Uji juga hari libur, jeda, dan tiket dibuka kembali.
- Mesin status: 14 transisi diterima, semua lainnya ditolak.
- Hak akses: tiap peran hanya bisa aksi yang diizinkan matriks `docs/04` Bagian 5.
- Tiket tidak bisa dihapus; riwayat dan audit tidak bisa diubah.
- Penolakan data wajib pajak pada deskripsi dan lampiran.

## Definisi selesai

Kriteria penerimaan story lolos, tes hijau, audit log tercatat, tidak ada data wajib pajak
terekam, dan BA sudah meninjau di lingkungan uji.

## Perintah

```bash
# PHP & Composer (Windows, path winget)
php artisan migrate
php artisan test
vendor/bin/pint

# Frontend
npm install && npm run build
```

## Status implementasi

- Sprint 1 (fondasi & master data) sedang dikerjakan.
- Laravel 12 scaffold selesai; paket pendukung dipasang.
- PostgreSQL disiapkan sebagai koneksi utama; SQLite hanya untuk bootstrap awal.
