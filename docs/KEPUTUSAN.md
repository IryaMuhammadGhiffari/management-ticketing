# Keputusan dan Default Sementara – TMS EGZY

File ini mencatat dua hal:

1. **Keputusan teknis** yang diambil saat implementasi.
2. **Default sementara** untuk pertanyaan terbuka di `docs/08`. Default ini **bukan jawaban
   final** dan tidak boleh dianggap kesepakatan bisnis.

Aturan pakai:

- Setiap default yang dipakai di kode diberi komentar `TODO-KEPUTUSAN`.
- Nilai disimpan sebagai data/konfigurasi, bukan hardcode, supaya bisa diganti tanpa ubah kode.
- Jika pertanyaan dijawab, perbarui baris di sini, lalu sesuaikan data/kontrak.
- Prefix `Q-` dipakai agar tidak bertabrakan dengan ID kebutuhan BRD (lihat `KONFLIK.md` K-09).

## 1. Keputusan teknis

| ID | Keputusan | Alasan |
| --- | --- | --- |
| D-01 | Memakai **Laravel 12**, bukan Laravel 11 | Laravel 11 sudah EOL dan seluruh rilisnya diblokir security advisory Composer |
| D-02 | PHP 8.3 dan PostgreSQL; SQLite hanya untuk bootstrap awal | Sesuai stack; PostgreSQL jadi koneksi utama aplikasi dan tes |
| D-03 | Semua transisi status lewat `TicketStatusService` | Mencegah transisi liar dan memusatkan aturan SLA/audit |
| D-04 | `WhatsAppGateway` memakai implementasi fake | Belum ada keputusan penyedia; MVP hanya template siap salin |
| D-05 | Hak akses memakai policy + spatie/laravel-permission | Sesuai dok 04 §5 dan aturan audit |
| D-06 | Audit trail memakai spatie/laravel-activitylog + tabel riwayat status append-only | Tiket tidak boleh hilang jejak |
| D-07 | Peta memakai Leaflet, data koordinat dari master lokasi | Sesuai NF-13; penyedia tile diputuskan saat desain teknis |
| D-08 | Format nomor tiket `TKT-YYMM-0001`, berita acara `BA-YYMM-0001` | Usulan FRS; masih bisa berubah (Q-N-01, Q-N-02) |

## 2. Pertanyaan terbuka dan default sementara

### Klien dan kontrak

| ID | Pertanyaan (dok 08) | Default sementara | Dampak | Tag |
| --- | --- | --- | --- | --- |
| Q-K-01 | Definisi jam kerja (K-01) | Senin–Jumat 08.00–16.00 WIB, tanpa hari libur, disimpan per kontrak | Hitungan SLA memakai jam ilustrasi sampai disepakati | `TODO-KEPUTUSAN` |
| Q-K-02 | Pihak kontrak pilot: provinsi atau kab/kota (K-02) | Tidak diisi di kode; data klien dibuat saat UAT | Tidak memblokir Sprint 1–2 | `TODO-KEPUTUSAN` |
| Q-K-03 | PKS Jawa Barat dan daerah lain (K-03) | Model kontrak dibuat generik per klien | Aturan SLA hanya diuji dengan contoh Sumbar | `TODO-KEPUTUSAN` |
| Q-K-04 | WhatsApp sebagai media resmi (K-04) | Dianggap belum resmi; `media_komunikasi` wajib diisi saat kontrak dibuat | Laporan tetap bisa dibuat, tetapi status kesepakatan disimpan eksplisit | `TODO-KEPUTUSAN` |
| Q-K-05 | Garansi dan M2M di dokumen pengadaan (K-05) | Tanggung jawab kategori default EGZY, kecuali ditandai pihak ketiga | Bisa keliru menentukan jeda SLA | `TODO-KEPUTUSAN` |

### Mitra

| ID | Pertanyaan | Default sementara | Dampak | Tag |
| --- | --- | --- | --- | --- |
| Q-MT-01 | Izin tertulis mitra (MT-01) | `izin_tertulis = false`; penugasan tetap bisa, tetapi muncul peringatan | Mitra tanpa izin tetap tercatat | `TODO-KEPUTUSAN` |

### Teknis

| ID | Pertanyaan | Default sementara | Dampak | Tag |
| --- | --- | --- | --- | --- |
| Q-TK-01 | API MDM (TK-01) | Tidak ada integrasi; `id_mdm` nullable | Semua data unit diisi manual | `TODO-KEPUTUSAN` |
| Q-TK-02 | Akses jaringan ke MDM On-Premise (TK-02) | Tidak dirancang | Integrasi MDM ditunda ke Fase 2 | `TODO-KEPUTUSAN` |
| Q-TK-03 | Koordinat unit (TK-03) | `latitude`/`longitude` nullable; lokasi tanpa koordinat ditandai *belum terpetakan* | Peta hanya menampilkan lokasi berkoordinat | `TODO-KEPUTUSAN` |
| Q-SLA-01 | Respons tercapai saat Triase + pesan status terkirim? | Ya: butuh keduanya. Penanda disimpan di `waktu_pesan_status_terkirim` | Angka respons bisa lebih lambat dari sekadar pindah status | `TODO-KEPUTUSAN` |
| Q-SLA-02 | Tiket dari *Selesai – menunggu konfirmasi* melanjutkan sisa waktu? | Ya, lanjut dari sisa waktu | Perlu diuji di UAT-17 | `TODO-KEPUTUSAN` |

### Internal EGZY

| ID | Pertanyaan | Default sementara | Dampak | Tag |
| --- | --- | --- | --- | --- |
| Q-IN-01 | Petugas cadangan helpdesk (IN-01) | Role Helpdesk bisa diberikan ke lebih dari satu akun | BEB-04 tetap harus dijalankan manual | `TODO-KEPUTUSAN` |
| Q-IN-02 | Lingkungan staging (IN-02) | Database dev/tes terpisah; tidak memakai data produksi | UAT butuh staging sebelum go-live | `TODO-KEPUTUSAN` |
| Q-IN-03 | Pemutus Go/No-Go (IN-03) | Direktur (sesuai dok 07) | Perlu persetujuan formal | `TODO-KEPUTUSAN` |
| Q-IN-04 | Total unit 65 atau 80 (IN-04) | Tidak di-hardcode | Tidak memblokir pengembangan | `TODO-KEPUTUSAN` |
| Q-IN-05 | 15 keluhan per minggu atau bulan (IN-05) | Tidak di-hardcode | Batas beban diukur saat pilot | `TODO-KEPUTUSAN` |
| Q-IN-06 | MP-04 naik ke Must? (IN-06) | Tetap Should; tidak dibangun di MVP | Peringkat hambatan belum ada | `TODO-KEPUTUSAN` |
| Q-IN-07 | Pembaca peta (IN-07) | Internal EGZY saja | Peta tidak diekspos ke klien | `TODO-KEPUTUSAN` |
| Q-IN-08 | Isi laporan tahunan RP-07 (IN-08) | Tidak dibangun di MVP | Baru dibutuhkan sebelum evaluasi tahunan | `TODO-KEPUTUSAN` |

## 3. Angka dan batas yang belum diputuskan

| ID | Parameter | Default sementara | Catatan |
| --- | --- | --- | --- |
| Q-N-01 | Format nomor tiket | `TKT-YYMM-0001` | Usulan FRS, berurutan per bulan |
| Q-N-02 | Format nomor berita acara | `BA-YYMM-0001` | Usulan FRS |
| Q-N-03 | Ukuran maksimal lampiran | 10 MB per berkas | `TODO-KEPUTUSAN` |
| Q-N-04 | Batas mundur `waktu_laporan` | 7 hari | `TODO-KEPUTUSAN` |
| Q-N-05 | Ambang SLA "mendekati" | Sisa ≤ 20% | `TODO-KEPUTUSAN` |
| Q-N-06 | Interval pembaruan indikator SLA | 60 detik | `TODO-KEPUTUSAN` |
| Q-N-07 | Batas biaya keputusan langsung Helpdesk | Rp 0 (semua berbiaya perlu persetujuan) | Paling aman |
| Q-N-08 | Target waktu input tiket cepat | 3 menit (hanya untuk pengukuran) | Bukan batas sistem |
| Q-N-09 | Retensi data | Masa kontrak + 2 tahun | `TODO-KEPUTUSAN`, perlu tinjauan legal |
| Q-N-10 | Tutup otomatis setelah tanpa respons PIC | Tidak dibangun (TT-02 Should) | Risiko: tiket bisa menggantung; lihat catatan |
| Q-N-11 | Batas reopen | Tidak dibangun (TT-03 Should) | Tiket berulang dibuat sebagai tiket baru bertaut |

## 4. Risiko yang diterima sementara

1. **SLA bisa berhenti tanpa batas** di *Selesai – menunggu konfirmasi* karena tutup otomatis
   (TT-02) masih Should. Mitigasi sementara: dashboard menampilkan tiket yang lama menunggu
   konfirmasi, dan Helpdesk wajib menutup manual. Ini dicatat sebagai risiko MVP.
2. **Jam kerja ilustrasi** dapat membuat laporan SLA berbeda dari PKS sampai Q-K-01 dijawab.
3. **Mitra tanpa izin tertulis** tetap bisa ditugaskan; sistem hanya memberi peringatan.

## 5. Cara menutup keputusan

Saat pertanyaan dijawab:

1. Isi kolom default dengan jawaban final dan tanggal.
2. Hapus tag `TODO-KEPUTUSAN` di kode terkait.
3. Perbarui data kontrak/parameter di database.
4. Jalankan ulang tes SLA dan UAT terkait.
