# Backlog MVP (MoSCoW) dan Draf CLAUDE.md – TMS EGZY

12 Nov 2026 · Rizal Fauzi

MVP dibangun dalam empat sprint berurutan dari 36 story Must, dengan go-live pilot pada minggu 9 sesuai Charter. BRD v0.4 memuat 70 kebutuhan (36 Must, 26 Should, 8 Could), dan semua Must sudah punya story di FRS.

**Dasar pengurutan:** (1) master data lebih dulu karena semua entitas bergantung padanya, (2) mesin SLA dibangun lebih awal karena paling berisiko dan paling menentukan nilai bukti kinerja, (3) berita acara, laporan, dan peta dibangun terakhir karena memakai data dari sprint sebelumnya.

**Penanda:** **Fakta** = dari BRD, FRS, atau PKS. **Saran** = usulan BA. Dokumen ini tidak memuat estimasi jam atau hari per story, karena estimasi hanya valid bila diberikan developer yang mengerjakan. Pembagian sprint adalah usulan dan perlu ditinjau developer.

## Backlog MVP: 36 story Must

Kolom Bergantung pada berisi story yang harus selesai lebih dulu. Semua story berasal dari FRS, dan nomor BRD-nya sama dengan nomor di belakang kode story.

### Sprint 1: Fondasi dan master data (8 story)

| Story | Judul | Bergantung pada |
| --- | --- | --- |
| US-MD-01 | Kelola klien | Tidak ada |
| US-MD-02 | Kelola kontrak dan parameter SLA | US-MD-01 |
| US-MD-03 | Kelola lokasi kiosk | US-MD-01 |
| US-MD-04 | Kelola unit kiosk | US-MD-02, US-MD-03 |
| US-MT-01 | Kelola data mitra | US-MD-01 |
| US-SLA-06 | Jam kerja, hari libur, dan zona waktu | US-MD-02 |
| US-AU-01 | Audit log | Tidak ada. Dibangun dari awal agar semua modul memakainya |
| US-AU-02 | Tiket tidak bisa dihapus | Aturan data dibuat sekarang, diuji di Sprint 2 setelah US-TK-01 |

### Sprint 2: Tiket inti dan tiket cepat (10 story)

| Story | Judul | Bergantung pada |
| --- | --- | --- |
| US-TK-01 | Membuat tiket penuh | US-MD-04 |
| US-TK-02 | Nomor tiket otomatis | US-TK-01 |
| US-TK-03 | Waktu laporan sesuai jam WhatsApp | US-TK-01 |
| US-TK-04 | Lampiran | US-TK-01 |
| US-TK-07 | Membatalkan tiket | US-TK-01, US-AU-01 |
| US-TC-01 | Tiket cepat untuk perbaikan remote | US-TK-01, US-TK-02 |
| US-TC-02 | Catatan tindakan remote | US-TC-01 |
| US-TR-01 | Menetapkan kategori dan prioritas | US-TK-01. Kategori awal diisi dari BRD Bagian 5 karena MD-06 berprioritas Should |
| US-TR-02 | Tanda status kontrak unit | US-MD-04 |
| US-SLA-01 | Menghitung SLA respons awal dan waktu pemulihan | US-SLA-06, US-TK-03 |

### Sprint 3: Penanganan, persetujuan, dan jeda SLA (10 story)

| Story | Judul | Bergantung pada |
| --- | --- | --- |
| US-PN-01 | Penugasan satu penanggung jawab | US-TR-01, US-MT-01 |
| US-PN-02 | Jenis penanganan | US-PN-01 |
| US-PN-04 | Mencatat hasil kunjungan mitra | US-PN-01 |
| US-NT-01 | Template pesan status | US-TK-01 |
| US-MT-02 | Menugaskan mitra lewat template WhatsApp | US-PN-01, US-NT-01 |
| US-AP-01 | Mengajukan persetujuan penanganan | US-TR-01 |
| US-AP-02 | Direktur menyetujui atau menolak | US-AP-01 |
| US-SLA-02 | Jeda otomatis | US-SLA-01, US-PN-01 |
| US-SLA-03 | Bukti jeda pihak ketiga | US-SLA-02, US-TK-04 |
| US-SLA-04 | Indikator sisa waktu SLA | US-SLA-01 |

### Sprint 4: Berita acara, penutupan, laporan, dan peta (8 story)

| Story | Judul | Bergantung pada |
| --- | --- | --- |
| US-BA-01 | Syarat tiket dinyatakan selesai | US-TC-02, US-PN-04 |
| US-BA-02 | Isi berita acara kunjungan | US-PN-04 |
| US-BA-03 | PDF berita acara | US-BA-02 |
| US-TT-01 | Menutup tiket | US-BA-01 |
| US-RP-01 | Dashboard tiket | US-SLA-01, US-TK-01 |
| US-RP-02 | Laporan SLA bulanan per Bapenda | US-SLA-03, US-TT-01 |
| US-MP-01 | Peta lokasi kiosk berdasarkan kondisi | US-MD-03, US-TR-01 |
| US-MP-02 | Filter jenis hambatan dan faktor lainnya | US-MP-01 |

**Catatan:** tiket cepat baru bisa ditutup setelah US-TT-01 di Sprint 4. Jika pilot ingin dicoba lebih awal, US-TT-01 dan US-BA-01 bisa dimajukan ke Sprint 3 dengan menggeser US-SLA-04 dan satu story lain ke Sprint 4, sesuai kapasitas developer (Saran).

## Backlog di luar MVP

Sebanyak 34 kebutuhan BRD bukan Must (26 Should dan 8 Could). Semuanya baru ditulis menjadi story setelah MVP stabil, kecuali yang tertulis bersyarat di bawah. Daftar ini mengelompokkan per modul dan menyebut syarat naik prioritas.

| Modul BRD | Should | Could | Yang sudah pasti dan syarat naik prioritas |
| --- | --- | --- | --- |
| Master data (MD) | 3 | 1 | MD-05 impor Excel, MD-06 kategori dan penanggung jawab, MD-07 data teknisi (Should). MD-08 QR unit (Could). MD-06 naik ke Must bila kategori awal dari BRD Bagian 5 tidak cukup |
| Tiket (TK) | 2 | 0 | Termasuk TK-05 |
| Triase (TR) | 1 | 0 | TR-03 sudah digabung ke SLA-03 |
| Persetujuan (AP) | 1 | 0 | |
| Penugasan (PN) | 1 | 1 | PN-03 (Should) |
| SLA | 1 | 0 | SLA-05 peringatan ambang. Bernilai tinggi bila helpdesk sering melewatkan respons 2 jam kerja |
| Berita acara (BA) | 1 | 0 | |
| Notifikasi (NT) | 2 | 0 | Termasuk NT-02 |
| Penutupan (TT) | 2 | 0 | TT-02 tutup otomatis, TT-03 buka kembali |
| Dashboard dan laporan (RP) | 3 | 2 | RP-03 ekspor Excel, RP-04 rekap akar masalah, RP-07 laporan evaluasi tahunan (Should). RP-05, RP-06 (Could). RP-07 dibutuhkan sebelum evaluasi tahunan PKS (Pasal 6 ayat 2) |
| Audit (AU) | 1 | 0 | |
| Peta (MP) | 4 | 1 | MP-03 dan MP-04 (Should). MP-04 naik ke Must bila Direktur membutuhkan peringkat hambatan yang bisa diurutkan |
| Mitra (MT) | 1 | 1 | MT-04 formulir tautan untuk mitra (Could) |
| Integrasi MDM (IN) | 3 | 2 | IN-01 sampai IN-05. Bersyarat pada jawaban API MDM dan akses jaringan ke MDM On-Premise (PKS Pasal 3 ayat 1) |
| **Total** | **26** | **8** | |

Rincian ID per kebutuhan ada di BRD Bagian 4. Tabel ini sengaja hanya menyebut ID yang sudah dipastikan, supaya tidak menebak.

## Jadwal sprint

Go-live pilot di minggu 9 adalah **fakta** dari Charter. Pembagian empat sprint dua mingguan di bawah ini adalah **saran**, dan baru berlaku setelah developer mengonfirmasi kapasitasnya.

[Diagram: usulan jadwal · 4 sprint, UAT, go-live pilot]

Sprint 4 sengaja memuat peta dan laporan karena keduanya memakai data tiket dan SLA dari sprint sebelumnya. Jika waktu mepet, story peta (US-MP-01, US-MP-02) adalah yang paling aman digeser ke setelah go-live, karena tidak menjadi syarat penutupan tiket atau bukti SLA.

## Draf CLAUDE.md untuk repositori TMS

File ini ditaruh di akar repositori supaya asisten AI agentic yang dipakai developer selalu membaca aturan domain sebelum menulis kode. Isinya **saran BA**, dan developer berhak mengubah bagian teknis (stack, perintah). Aturan domain di bagian tengah berasal dari BRD, FRS, dan PKS, jadi perubahannya harus lewat BA.

```markdown
# CLAUDE.md – TMS EGZY

## Tujuan
Ticket Management System untuk keluhan kiosk EGZY setelah BAST. Pengguna: helpdesk (1 orang),
Direktur, Admin. Klien (Bapenda) dan mitra lapangan TIDAK login; mereka berkomunikasi lewat WhatsApp.

## Dokumen acuan (baca sebelum mengerjakan story)
- BRD v0.4, FRS (user story + kriteria penerimaan), Spesifikasi Model Data dan Status.
- PKS klien (contoh: Bapenda Sumbar No. 022/210/UPTD.SIPD-Bapenda/2026).
- Jika dokumen dan kode berbeda, dokumen yang benar. Jika dokumen ambigu, TANYA, jangan menebak.

## Stack (usulan, belum final)
Laravel + Filament, MySQL atau PostgreSQL. Kode milik PT EGZY Nusantara Solusi.

## Aturan domain yang tidak boleh dilanggar
1. Titik awal SLA = waktu_laporan (waktu pesan WhatsApp diterima), bukan waktu input.
2. SLA kontrak hanya satu angka: respons awal (Sumbar: 2 jam kerja). Waktu pemulihan adalah metrik.
   Jangan menampilkan target penyelesaian internal ke klien.
3. Hanya DUA status yang menjeda SLA: Menunggu pihak ketiga (wajib bukti) dan
   Selesai – menunggu konfirmasi. Menunggu persetujuan Direktur dan keterlambatan mitra TIDAK menjeda.
4. Jam kerja, hari libur, dan angka SLA dibaca dari data Kontrak. Jangan hardcode.
5. Status hanya berpindah lewat 14 transisi di FRS. Selain itu ditolak sistem.
6. Tiket tidak pernah dihapus, hanya dibatalkan dengan alasan. Riwayat status dan audit log
   bersifat tambah-saja (append-only).
7. Satu tiket menunjuk satu unit. Klien, lokasi, kontrak turun dari unit.
8. Tutup tiket hanya jika kategori, penyebab, pihak_penyebab, dan konfirmasi PIC terisi.
9. JANGAN simpan data wajib pajak (NIK, nama WP, plat, nominal, transaksi). Dari MDM hanya
   metadata perangkat.
10. Angka bertanda [x] di dokumen belum diputuskan. Jangan isi sendiri; jadikan konfigurasi dan tanyakan.

## Yang tidak boleh dilakukan
- Menyalin kode berlisensi GPL/AGPL (GLPI, Zammad, FreeScout, osTicket).
- Menaruh kredensial, kunci API, atau data klien di repositori. Pakai variabel lingkungan.
- Mengirim pesan WhatsApp otomatis di MVP. MVP memakai template siap salin.
- Mengerjakan story Should atau Could sebelum semua Must di sprint berjalan selesai.
- Mengubah transisi status, perhitungan SLA, atau model data tanpa pembaruan dokumen oleh BA.
- Menulis teks untuk klien yang memosisikan EGZY selain sebagai PIHAK KEDUA (pelaksana).

## Cara kerja per story
1. Baca story di FRS beserta kriteria penerimaannya.
2. Tulis tes terlebih dahulu, lalu kode. Satu cabang per story, commit kecil.
3. Jangan mengubah file di luar cakupan story. Catat temuan di luar cakupan sebagai catatan.
4. Jalankan seluruh tes sebelum menyatakan selesai.

## Tes yang wajib ada
- Perhitungan SLA: contoh jam kerja 08.00-16.00, laporan Jumat 15.30, balasan Senin 09.00
  menghasilkan 1,5 jam kerja. Uji juga hari libur, jeda, dan tiket dibuka kembali.
- Mesin status: 14 transisi diterima, semua lainnya ditolak.
- Hak akses: tiap peran hanya bisa aksi yang diizinkan matriks di spesifikasi.
- Tiket tidak bisa dihapus; riwayat dan audit tidak bisa diubah.

## Definisi selesai
Kriteria penerimaan story lolos, tes hijau, audit log tercatat, tidak ada data wajib pajak
terekam, dan BA sudah meninjau di lingkungan uji.

## Perintah
[isi oleh developer: instal, jalankan, tes, migrasi]
```

Bagian yang sengaja dibiarkan kosong: perintah build dan tes, karena bergantung pada stack final yang diputuskan developer.

## Keputusan yang masih menahan backlog

Tiga keputusan menahan story tertentu. Sisanya tidak menghalangi Sprint 1 dan Sprint 2.

| Keputusan | Menahan | Pada sprint |
| --- | --- | --- |
| Jam kerja disepakati dan apakah PKS Jawa Barat sama dengan Sumbar | US-MD-02, US-SLA-01, US-SLA-06 (nilainya, bukan strukturnya) | Sprint 1 dan 2 |
| Izin tertulis mitra (PKS Pasal 4 ayat 2 huruf h) dan WhatsApp sebagai media resmi | US-MT-01, US-MT-02, US-PN-04 (pakai di lapangan, bukan pembangunan) | Sebelum go-live |
| Jawaban teknis MDM dan akses ke MDM On-Premise | IN-01..IN-05 (di luar MVP) | Setelah MVP |

Pertanyaan terbuka lain (angka `[x]`, template kop EGZY, koordinat lokasi, peta untuk klien atau internal) ada di FRS dan BRD Bagian 12.

**Persetujuan**

| Peran | Nama | Tanda tangan | Tanggal |
| --- | --- | --- | --- |
| Disusun oleh (Business Analyst) | [nama] | | |
| Ditinjau oleh (Developer internal) | [nama] | | |
| Disetujui oleh (Direktur) | [nama] | | |
