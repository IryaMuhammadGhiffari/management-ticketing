# Stakeholder, RACI, dan Proses To-Be – EGZY Ticket Management System

6 Nov 2026 · Rizal Fauzi

## Pemetaan stakeholder

Direktur dan helpdesk menentukan berhasil atau tidaknya sistem ini, jadi keduanya dilibatkan sejak BRD. Pimpinan Bapenda cukup menerima laporan SLA bulanan, tetapi laporan itu menjadi dasar keputusan perpanjangan langganan.

*[Diagram pemetaan stakeholder · pengaruh vs kepentingan ada di dokumen aslinya.]*

Penempatan kuadran adalah saran penyusun berdasarkan peran di Project Charter. PIC klien ditempatkan di kuadran "informasikan" karena mereka tetap memakai WhatsApp dan tidak mengoperasikan sistem.

## Alur proses to-be

Klien tetap melapor lewat WhatsApp. Perubahannya ada di sisi EGZY: setiap laporan menjadi tiket bernomor, melewati tiga titik keputusan, dan hanya bisa selesai setelah berita acara terisi.

*[Diagram alur proses to-be ada di dokumen aslinya.]*

Kalau masalah yang sama muncul lagi setelah konfirmasi, tiket dibuka kembali di nomor yang sama, bukan dibuat tiket baru.

## Status tiket dan perlakuan SLA

Ada delapan status. Hitungan SLA hanya berhenti di dua kondisi: menunggu pihak ketiga dan menunggu konfirmasi klien. Status internal EGZY, termasuk menunggu persetujuan Direktur, **tidak** menghentikan SLA. Aturan ini mengikuti logika bahwa keterlambatan internal tetap menjadi tanggung jawab EGZY, dan selaras dengan PKS Sumbar Pasal 9 ayat 4–5 (jeda hanya untuk akses, persetujuan, atau gangguan pihak lain di luar kendali EGZY). SLA kontrak hanya respons awal 2 jam kerja (Pasal 9 ayat 2).

| # | Status | Arti | Hitungan SLA | Siapa yang mengubah |
| --- | --- | --- | --- | --- |
| 1 | Baru | Tiket dibuat dari laporan WhatsApp | Mulai berjalan (waktu laporan diterima) | Helpdesk |
| 2 | Triase | Kategori, prioritas, dan status kontrak unit dicek | Berjalan | Helpdesk |
| 3 | Menunggu persetujuan | Penanganan butuh biaya atau kunjungan | Berjalan | Direktur (setuju/tolak) |
| 4 | Dikerjakan | Ditangani remote (MDM) atau kunjungan teknisi | Berjalan | Helpdesk (remote) / mitra lewat helpdesk (kunjungan) |
| 5 | Menunggu pihak ketiga | Penyebab di luar EGZY: listrik, host bank | **Berhenti**, wajib isi penyebab dan bukti | Helpdesk |
| 6 | Selesai – menunggu konfirmasi | Perbaikan selesai. Catatan tindakan terisi (remote) atau berita acara kunjungan terisi | **Berhenti** (waktu penyelesaian tercatat) | Helpdesk |
| 7 | Ditutup | PIC mengonfirmasi, atau tidak merespons dalam [x] hari | Final | Helpdesk / otomatis |
| 8 | Dibuka kembali | Masalah yang sama muncul dalam [x] hari setelah ditutup | Berjalan kembali, tetap di tiket yang sama | Helpdesk |

Status *Dibatalkan* dipakai untuk laporan duplikat atau salah lapor, dan tidak masuk hitungan SLA.

## Matriks RACI

Helpdesk menjadi *Responsible* di 10 dari 13 aktivitas, termasuk perbaikan remote lewat MDM. Ini titik rawan karena helpdesk hanya 1 orang, sehingga form input cepat dan petugas cadangan menjadi syarat MVP.

R = melaksanakan · A = penanggung jawab akhir · C = dimintai masukan · I = diberi informasi

| Aktivitas | PIC klien | Helpdesk | Direktur | Mitra lapangan | Developer | Pimpinan Bapenda |
| --- | --- | --- | --- | --- | --- | --- |
| Melaporkan keluhan via WhatsApp | R | I | | | | |
| Membuat tiket (tiket cepat atau penuh) | C | R/A | | | | |
| Triase: kategori, prioritas, cek kontrak | C | R/A | I | | | |
| Menyetujui penanganan berbiaya atau kunjungan | | R | A | | | |
| Menangani masalah remote lewat MDM | I | R/A | | | C (bila bug aplikasi) | |
| Menugaskan mitra untuk kunjungan | C | R/A | | I | | |
| Melaksanakan kunjungan lapangan | C | A | | R | | |
| Mencatat jeda pihak ketiga beserta bukti | C | R/A | I | | | |
| Mengisi catatan tindakan (penanganan remote) | | R/A | | | | |
| Mengisi berita acara kunjungan | C (konfirmasi) | R/A (input) | | R (laporan hasil) | | |
| Mengabarkan status ke grup WhatsApp | I | R/A | | I | | |
| Konfirmasi dan menutup tiket | R | A | | I | | |
| Menyusun laporan SLA bulanan | | R | A | | | I |

Catatan: kolom Developer hanya terlibat saat tiket disebabkan bug aplikasi kiosk. Pemeliharaan sistem tiket sendiri berada di luar matriks ini. Mitra lapangan bukan pihak ketiga dalam arti jeda SLA: keterlambatan mitra tetap menjadi tanggung jawab EGZY, dan mitra tidak login ke sistem di MVP.

## Aturan bisnis turunan

Aturan-aturan ini lahir dari proses di atas. Semuanya akan menjadi validasi di sistem dan acceptance criteria di BRD.

1. Setiap tiket wajib terhubung ke satu unit kiosk (nomor seri). Tiket tanpa unit tidak bisa disimpan.
2. Waktu laporan dicatat sesuai jam pesan WhatsApp diterima, bukan jam tiket diinput. Helpdesk boleh mengisinya mundur, dan setiap perubahan tercatat di log.
3. Saat tiket dibuat, sistem menampilkan status kontrak unit (masa *include*, berlangganan, atau berakhir). Unit yang masa layanan 1 tahunnya berakhir (PKS Pasal 9 ayat 7–9) ditandai dan diteruskan ke Direktur.
4. Status *Menunggu pihak ketiga* wajib diisi pihak penyebab (listrik, host bank, lainnya), keterangan, dan minimal satu bukti (foto atau tangkapan layar).
5. Tiket tidak bisa masuk status *Selesai* tanpa berita acara perbaikan yang terisi.
6. Persetujuan Direktur hanya diperlukan untuk penanganan yang butuh biaya atau kunjungan lapangan (asumsi, menunggu keputusan).
7. Tiket yang dibuka kembali tetap memakai nomor yang sama, dan jumlah *reopen* dicatat sebagai indikator kualitas perbaikan.
8. Setiap perubahan status menghasilkan template pesan siap salin untuk grup WhatsApp klien.
9. Kategori dan penyebab wajib diisi sebelum tiket ditutup, sebagai bahan rekap akar masalah (MDM, KTP reader, dan lainnya).

## Pertanyaan terbuka dan asumsi

Dokumen ini memakai empat asumsi yang belum dikonfirmasi. Kalau salah satunya berubah, alur dan RACI perlu direvisi.

**Asumsi yang dipakai**

- Persetujuan Direktur hanya untuk penanganan berbiaya atau kunjungan.
- Status internal EGZY dan keterlambatan mitra tidak menghentikan SLA. Sejalan dengan PKS Sumbar Pasal 9 ayat 4–5.
- Helpdesk menangani sendiri sekitar 70% masalah lewat MDM. Kunjungan lapangan dikerjakan mitra eksternal.
- Layanan helpdesk hanya di jam kerja, dan SLA dihitung dalam jam kerja. PKS Sumbar menyebut "jam kerja" (Pasal 9 ayat 2) tanpa definisi, jadi perlu ditegaskan lewat berita acara atau adendum.

**Pertanyaan**

- [ ] Siapa mitra kunjungan di tiap wilayah, berapa orang, dan apakah perjanjian dengan mitra sejalan dengan SLA PKS?
- [ ] Berapa hari batas konfirmasi PIC sebelum tiket ditutup otomatis, dan berapa hari batas *reopen*?
- [ ] Apakah berita acara kunjungan perlu ditandatangani PIC klien, atau cukup foto dan konfirmasi WhatsApp? Diisi mitra atau helpdesk?
- [ ] Siapa petugas cadangan saat helpdesk berhalangan, dan apakah sistem harus bisa dipakai orang itu tanpa pelatihan panjang?
- [ ] Bagaimana penanganan unit dengan kontrak berakhir: tetap dilayani berbayar, atau ditolak?
- [ ] Jam kerja helpdesk (hari dan jam), dan kesepakatan tertulisnya dengan Bapenda.
- [ ] Izin tertulis PIHAK PERTAMA untuk mitra lapangan (PKS Pasal 4 ayat 2 huruf h) dan kesepakatan tertulis bahwa WhatsApp adalah media laporan resmi (Pasal 9 ayat 2, Pasal 11). Perlu ditinjau legal.
- [ ] Pertanyaan yang masih terbuka di Project Charter dan BRD tetap berlaku.
