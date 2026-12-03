# Simulasi Demo EGZY TMS

Panduan singkat untuk mempresentasikan aplikasi. Semua data di sini **fiktif** dan hanya untuk demo lokal.

## 1. Menyiapkan demo

Prasyarat: PostgreSQL berjalan di `127.0.0.1:5432`, database `egzy_tms`, dan web server aktif di `http://127.0.0.1:8000`.

Pastikan `.env` berisi `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` (contoh ada di `.env.example`). Tanpa itu, akun admin tidak dibuat.

```powershell
cd "C:\App\projek manajemen tiketing"

# Isi ulang database + data demo
php artisan migrate:fresh --seed --force
php artisan db:seed --class=DemoSeeder --force
```

Jalankan web server (dari folder `public`):

```powershell
cd "C:\App\projek manajemen tiketing\public"
php -S 127.0.0.1:8000 -t . "..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
```

Buka `http://127.0.0.1:8000/admin`.

## 2. Akun demo

| Peran | Email | Password | Bisa melihat |
|---|---|---|---|
| Admin | `admin@egzy.local` | `password` | Semua master data, tiket, audit log |
| Helpdesk | `helpdesk@egzy.local` | `password` | Tiket, master data (baca) |
| Direktur | `direktur@egzy.local` | `password` | Tiket, dashboard, audit log |

> Kredensial ini hanya untuk lokal. Jangan dipakai di produksi.

## 3. Alur cerita 10 menit

### Pembuka (1 menit)

> "EGZY TMS adalah sistem tiket untuk keluhan kiosk pasca-BAST. Pilotnya di Kepulauan Mentawai dan Sawahlunto. Fokus MVP: satu pintu pencatatan tiket, SLA yang bisa diaudit, dan jejak perubahan yang tidak bisa dihapus."

Sebutkan tiga peran: **Admin** mengelola data induk, **Helpdesk** menangani tiket, **Direktur** memantau dan mengaudit.

### Layar 1 — Login

![Halaman login](demo/01-login.png)

- Tampilan berbahasa Indonesia (`APP_LOCALE=id`).
- Hanya tiga peran di atas yang boleh masuk panel.
- Belum ada registrasi publik; akun dibuat admin.

### Layar 2 — Dashboard

![Dashboard](demo/02-dashboard.png)

Ceritakan:

- Angka **tiket terbuka** dihitung dari tabel tiket yang sama dengan daftar tiket.
- Kartu per status: baru, dikerjakan, menunggu pihak ketiga, menunggu konfirmasi, ditutup bulan ini.
- Tabel **tiket terbuka terbaru** bisa difilter per klien dan status, lalu diklik untuk membuka tiket.
- Data saat ini: 2 klien pilot, 6 unit kiosk, 14 tiket contoh.
- Menu kiri dipisah menjadi **Operasional** (Tiket) dan **Data induk** (Klien, Kontrak, Lokasi, Unit, Kategori, Mitra).

### Layar 3 — Daftar tiket

![Daftar tiket](demo/03-daftar-tiket.png)

Tunjukkan:

- Nomor tiket otomatis berformat `TKT-YYMM-0001`.
- Kolom klien, unit, lokasi, kategori, pelapor, prioritas, status, dan waktu laporan.
- Filter **status**, **prioritas**, dan **klien**.
- Badge warna: P1 merah, P2 kuning, P3 biru; status hijau untuk selesai/ditutup.
- Pencarian nomor tiket, nomor seri unit, dan nama pelapor.

### Layar 4 — Detail tiket dan audit trail

![Detail tiket](demo/04-detail-tiket.png)

Empat bagian yang perlu ditunjuk:

1. **Ringkasan tiket** — nomor, status, prioritas, waktu laporan/input, pelapor, deskripsi.
2. **Perangkat dan lokasi** — nomor seri, tipe kiosk, versi aplikasi, lokasi, klien, status layanan unit.
3. **Klasifikasi dan penanganan** — kategori, subkategori, jenis penanganan (remote MDM/kunjungan mitra), penyebab, pihak penyebab, penanggung jawab.
4. **Jejak waktu dan SLA** — respons awal, selesai, ditutup, apakah dihitung SLA, alasan pembatalan.

Tab **Riwayat perubahan (audit log)** hanya terlihat untuk Admin dan Direktur. Isinya: waktu, peristiwa, pelaku, dan nilai **sebelum → sesudah**.

> "Tiket tidak pernah dihapus. Kalau laporan keliru, tiket dibatalkan dengan alasan, dan jejaknya tetap ada."

### Layar 5 — Klien dan unit

![Daftar klien](demo/05-daftar-klien.png)

![Daftar unit](demo/07-daftar-unit.png)

- Satu klien punya banyak lokasi; satu lokasi punya banyak unit.
- Unit menyimpan nomor seri, tanggal BAST, akhir masa layanan, status layanan, dan versi aplikasi.
- Perpindahan unit menyimpan riwayat lokasi (bukan menimpa data lama).
- Klien/unit yang sudah punya kontrak atau tiket tidak bisa dihapus; cukup dinonaktifkan.

### Layar 6 — Kontrak dan SLA sebagai data

![Kontrak dan parameter SLA](demo/06-kontrak-sla.png)

- Target respons per prioritas disimpan di tabel `contract_sla_targets`, bukan di kode.
- Jam kerja dan hari libur juga per kontrak (`contract_work_hours`, `contract_holidays`).
- Dua basis hitungan: **jam kerja** atau **kalender**.
- Yang boleh mengubah master data hanya Admin.
- SLA hanya dijeda pada dua status: **Menunggu pihak ketiga** dan **Selesai – menunggu konfirmasi**.

### Layar 7 — Tampilan ponsel

![Daftar tiket di ponsel](demo/08-mobile-daftar-tiket.png)

- Tabel berubah menjadi kartu yang bisa dibaca di layar kecil.
- Filter dan pencarian tetap tersedia.

## 4. Aturan yang sering ditanyakan

| Pertanyaan | Jawaban singkat |
|---|---|
| Berapa status tiket? | 8 status, 14 perpindahan yang diizinkan. Semua perpindahan lewat satu mesin status. |
| Kapan SLA berhenti? | Hanya saat menunggu pihak ketiga dan selesai menunggu konfirmasi. |
| Apakah data wajib pajak disimpan? | Tidak. Sistem hanya menyimpan data tiket dan perangkat. |
| Apakah tiket bisa dihapus? | Tidak, untuk peran mana pun. Pembatalan memakai alasan dan tetap tercatat. |
| Apakah audit log bisa diubah? | Tidak. Model audit menolak update dan delete. |
| WhatsApp terhubung ke provider? | Belum. Ada antarmuka `WhatsAppGateway` dengan implementasi palsu; provider belum dipilih. |
| Apakah laporan PDF sudah ada? | Belum. Itu Sprint berikutnya (RP-02). |

## 5. Posisi implementasi saat demo

Sudah ada:

- Fondasi master data: klien, kontrak, lokasi, unit, kategori, mitra.
- Tiga peran dan policy akses sesuai dok 04 Bagian 5.
- Tiket: daftar, detail, pencarian, filter, dan larangan hapus.
- Audit trail per tiket, hanya untuk Admin/Direktur.
- Dashboard ringkasan tiket (RP-01, versi awal).
- Perhitungan jam kerja dan kalender SLA sebagai layanan terpisah.

Belum ada (Sprint berikutnya):

- Form pencatatan tiket dan mesin transisi status di UI.
- Penghitung SLA berjalan dan daftar tiket mendekati/melewati SLA.
- Integrasi WhatsApp dan pesan status.
- Laporan SLA bulanan PDF.

## 6. Jika demo gagal

- Cek PostgreSQL: `Get-Process postgres` atau lihat `C:\pgsql\pg.log`.
- Cek server: buka `http://127.0.0.1:8000/health`.
- Jika halaman pertama lambat (5–15 detik), itu kompilasi Blade pertama; request berikutnya normal.
- Reset cepat: `php artisan migrate:fresh --seed --force` lalu `php artisan db:seed --class=DemoSeeder --force`.
