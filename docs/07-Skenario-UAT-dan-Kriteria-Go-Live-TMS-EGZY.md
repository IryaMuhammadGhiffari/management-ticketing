# Skenario UAT dan Kriteria Go-Live – TMS EGZY

12 Nov 2026 · Rizal Fauzi

UAT membuktikan bahwa TMS memenuhi kriteria penerimaan di FRS dengan data pilot yang nyata, sebelum go-live pilot di minggu 9. Go-live hanya diputuskan bila semua skenario Must lulus, tidak ada cacat Kritis atau Tinggi yang terbuka, dan beban kerja helpdesk tidak melebihi batas.

**Acuan:** FRS (36 story dan kriteria penerimaan), BRD v0.4 Bagian 10 (AC-1 sampai AC-9), Spesifikasi Model Data dan Status, dan PKS klien pilot.

**Pelaku**

| Peran | Tugas di UAT |
| --- | --- |
| Helpdesk | Penguji utama: menjalankan skenario dengan alur kerja sehari-hari |
| Direktur | Menguji persetujuan, dashboard, laporan; memutuskan go/no-go |
| Developer | Menyiapkan data uji, memperbaiki cacat, memastikan tes otomatis hijau |
| Business Analyst | Memfasilitasi, mencatat hasil, dan memastikan setiap kriteria FRS tertutup |

Klien dan mitra tidak login, sehingga tidak ikut menguji sistem. **Saran:** minta satu PIC klien pilot membaca contoh pesan status dari template untuk memastikan isinya jelas.

**Syarat mulai UAT**

- Sprint 1 sampai 4 selesai dan tes otomatis (SLA, transisi status, hak akses) hijau.
- Data master pilot sudah dimasukkan: klien, kontrak, lokasi beserta koordinat, unit, dan mitra.
- Jam kerja kontrak sudah disepakati. Tanpa itu skenario SLA tidak bisa dinilai.

**Syarat lulus UAT**

- Semua skenario berprioritas Must lulus.
- Tidak ada cacat berstatus Kritis atau Tinggi yang masih terbuka.
- Uji beban kerja helpdesk (Bagian 4) lolos.
- Direktur dan Developer menandatangani lembar persetujuan.

**Tingkat keparahan cacat**

| Tingkat | Arti | Contoh |
| --- | --- | --- |
| Kritis | Data salah atau hilang, atau hitungan SLA salah | Tiket bisa dihapus, SLA tidak berhenti saat jeda, waktu laporan salah |
| Tinggi | Alur utama tidak bisa dijalankan | Tiket cepat tidak bisa disimpan, tidak bisa menutup tiket |
| Sedang | Ada jalan keluar tetapi merepotkan | Filter peta lambat, tata letak PDF berantakan |
| Rendah | Tampilan atau teks | Salah ketik, warna kurang jelas |

## 1. Data uji

UAT berjalan di **lingkungan uji terpisah dari produksi**. Alasannya: tiket tidak bisa dihapus (AU-02), sehingga tiket uji yang masuk produksi akan menjadi catatan permanen dan mengotori laporan SLA. Lingkungan uji direset sebelum go-live.

| Data | Kebutuhan minimal | Untuk menguji |
| --- | --- | --- |
| Klien dan kontrak | 1 klien pilot, 1 kontrak aktif. Respons awal 2 jam kerja. Jadwal jam kerja dan hari libur diisi sesuai kesepakatan `[jam kerja disepakati]` | SLA, jam kerja |
| Lokasi | Minimal 2 lokasi pilot, lengkap dengan koordinat | Peta, data unit |
| Unit kiosk | Minimal 5 unit: 3 dalam masa layanan, 1 masa layanan berakhir, 1 lokasi sama dengan unit lain | Status kontrak unit, satu tiket satu unit |
| Kategori | Seluruh kategori awal dari BRD Bagian 5 | Triase, penanggung jawab penyebab |
| Mitra | 1 mitra dengan izin tertulis tercatat dan 1 tanpa izin | Penugasan kunjungan, peringatan izin |
| Pengguna | Admin, Helpdesk, helpdesk cadangan, dan Direktur, masing-masing akun pribadi | Hak akses |
| Hari libur | Minimal 1 tanggal libur dalam periode uji | Hitungan jam kerja |
| Lampiran | Foto dan screenshot contoh tanpa data wajib pajak | Lampiran, bukti jeda |

Data wajib pajak nyata tidak boleh dipakai sebagai data uji (NF-14).

## 2. Skenario UAT

Ada 38 skenario berprioritas Must, dikelompokkan per area. AC-1 sampai AC-5, AC-7, dan AC-9 dari BRD Bagian 10 sudah menjadi bagian dari daftar ini. AC-6 (buka kembali, TT-03) dan sebagian AC-8 (MP-03) berstatus Should, sehingga baru diuji bila fiturnya dibangun. Contoh jam di bawah memakai jam kerja ilustrasi 08.00–16.00 Senin sampai Jumat, **bukan** jam kerja kontrak.

### 2.1 Pencatatan tiket dan tiket cepat

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-01 | Tiket tanpa unit (AC-1) | Helpdesk mengisi form tanpa memilih unit. Tiket tidak bisa disimpan dan muncul pesan wajib pilih unit | TK-01 |
| UAT-02 | Nomor tiket otomatis | Buat dua tiket berturut-turut. Nomor unik dan sesuai format. Tidak ada kolom nomor yang bisa diketik | TK-02 |
| UAT-03 | Input terlambat (AC-2) | Pesan WA diterima 08.10, tiket diinput 09.00, waktu laporan diisi 08.10. SLA dihitung dari 08.10, waktu input tercatat terpisah, perubahan tercatat di audit log. Waktu laporan lebih mundur dari batas `[x]` ditolak | TK-03, SLA-01 |
| UAT-04 | Lampiran | Unggah foto dan screenshot. Berkas melebihi ukuran `[x]` ditolak. Lampiran hanya bisa dibuka pengguna yang berhak | TK-04 |
| UAT-05 | Batalkan tiket | Pembatalan wajib beralasan, status menjadi Dibatalkan. Tidak ada tombol atau jalur untuk menghapus tiket | TK-07, AU-02 |
| UAT-06 | Tiket cepat (AC-9) | Helpdesk mengisi unit dan jenis masalah lalu menekan Selesai. Tiket tersimpan dengan waktu laporan, catatan tindakan, status Selesai – menunggu konfirmasi, tanpa berita acara penuh. Riwayat status tetap lengkap | TC-01, TC-02 |

### 2.2 Triase dan status kontrak

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-07 | Triase | Tiket tidak bisa pindah ke Triase sebelum kategori dan prioritas terisi. Saat pindah, waktu respons awal tercatat | TR-01 |
| UAT-08 | Unit masa layanan berakhir (AC-5) | Buat tiket untuk unit yang masa layanannya berakhir. Muncul tanda, tiket diteruskan ke Direktur, dan tidak masuk SLA kontrak | TR-02 |
| UAT-09 | Tanpa kontrak aktif | Buat tiket untuk unit yang kontraknya tidak aktif pada tanggal laporan. Tiket tetap bisa dibuat, `dihitung_sla` bernilai salah, Direktur diberi tahu | TR-02, MD-02 |

### 2.3 SLA

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-10 | Respons awal dalam jam kerja | Laporan 08.10, balasan pertama 09.00. Respons awal 0,83 jam kerja dan berstatus aman | SLA-01 |
| UAT-11 | Respons awal lintas akhir pekan | Laporan Jumat 15.30, balasan Senin 09.00. Respons awal 1,5 jam kerja, memenuhi target 2 jam kerja | SLA-01, SLA-06 |
| UAT-12 | Hari libur | Laporan sebelum tanggal libur uji. Hari libur tidak dihitung sebagai jam kerja | SLA-06 |
| UAT-13 | Respons terlambat | Balasan pertama melewati 2 jam kerja. Status terlewat tercatat dan tampil di daftar tiket | SLA-01, SLA-04 |
| UAT-14 | Jeda pihak ketiga (AC-3) | Ubah status ke Menunggu pihak ketiga tanpa bukti: ditolak. Dengan pihak penyebab, keterangan, dan bukti: hitungan berhenti dan durasi jeda tercatat | SLA-02, SLA-03 |
| UAT-15 | Persetujuan tidak menjeda | Tiket menunggu persetujuan Direktur beberapa jam. Waktu pemulihan tetap berjalan | SLA-02 |
| UAT-16 | Keterlambatan mitra tidak menjeda | Tiket kunjungan menunggu mitra. Waktu pemulihan tetap berjalan | SLA-02 |
| UAT-17 | Menunggu konfirmasi | Status Selesai – menunggu konfirmasi menghentikan hitungan. Bila PIC melapor belum selesai, tiket kembali ke Dikerjakan dan melanjutkan sisa waktu (usulan) | SLA-02 |
| UAT-18 | Indikator sisa waktu | Indikator berubah aman, mendekati, terlewat sesuai ambang `[x]` seiring waktu | SLA-04 |
| UAT-19 | Waktu pemulihan | Tiket dengan dua jeda. Waktu pemulihan sama dengan hitungan manual: jam kerja total dikurangi total jeda | SLA-01, SLA-03 |

### 2.4 Persetujuan, penugasan, dan penanganan mitra

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-20 | Mengajukan persetujuan | Dari Triase, helpdesk mengajukan dengan alasan dan estimasi biaya. Tanpa keduanya ditolak. Status menjadi Menunggu persetujuan | AP-01 |
| UAT-21 | Direktur memutuskan | Setuju: tiket ke Dikerjakan. Tolak tanpa catatan: ditolak sistem. Tolak dengan catatan: kembali ke Triase | AP-02 |
| UAT-22 | Satu penanggung jawab | Tiket tidak bisa berstatus Dikerjakan tanpa penanggung jawab. Penggantian tercatat dengan waktu dan alasan | PN-01 |
| UAT-23 | Jenis penanganan | Pilih remote MDM atau kunjungan mitra. Pilihan ini menentukan apakah berita acara lengkap diwajibkan | PN-02 |
| UAT-24 | Pesan status | Setiap perubahan status menghasilkan teks template yang terisi nomor tiket, unit, dan status, siap disalin ke WhatsApp | NT-01 |
| UAT-25 | Menugaskan mitra | Template penugasan terisi unit, lokasi, dan keluhan. Mitra tanpa izin tertulis tercatat memunculkan peringatan | MT-02 |
| UAT-26 | Hasil kunjungan mitra | Helpdesk mencatat hasil kunjungan yang dikirim mitra lewat WhatsApp. Tindakan, hasil, dan waktu tercatat di tiket | PN-04 |

### 2.5 Berita acara dan penutupan

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-27 | Kunjungan selesai tanpa berita acara (AC-4) | Helpdesk memilih Selesai pada tiket kunjungan tanpa berita acara. Ditolak, dan sistem membuka form berita acara | BA-01 |
| UAT-28 | Remote cukup catatan tindakan | Tiket remote bisa selesai dengan catatan tindakan, tanpa berita acara lengkap | BA-01, TC-02 |
| UAT-29 | Berita acara dan PDF | Isi berita acara kunjungan. PDF berkop EGZY terbentuk dengan nomor, tindakan, hasil, dan konfirmasi PIC | BA-02, BA-03 |
| UAT-30 | Syarat menutup tiket | Tutup tanpa kategori, penyebab, pihak penanggung jawab penyebab, atau konfirmasi PIC: ditolak. Lengkap: status Ditutup | TT-01 |
| UAT-31 | Transisi tidak sah | Coba pindah Baru ke Ditutup, atau Ditutup ke Dikerjakan. Ditolak sistem | Aturan transisi FRS |

### 2.6 Hak akses dan audit

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-32 | Hak akses per peran | Helpdesk tidak bisa mengubah parameter SLA. Admin tidak bisa memutuskan persetujuan. Setiap peran hanya bisa aksi pada matriks spesifikasi | Spesifikasi, NF-04 |
| UAT-33 | Audit log | Ubah waktu laporan, parameter SLA, dan hak akses. Semua tercatat dengan pengguna dan waktu, dan tidak bisa diedit | AU-01 |
| UAT-34 | Riwayat tidak bisa diubah | Riwayat status dan audit log tidak bisa diubah atau dihapus oleh peran mana pun | AU-01, AU-02 |

### 2.7 Dashboard, laporan, dan peta

| ID | Skenario | Langkah dan hasil yang diharapkan | Acuan |
| --- | --- | --- | --- |
| UAT-35 | Dashboard | Dashboard menampilkan tiket terbuka per status dan klien, serta tiket yang mendekati atau melewati SLA, sesuai data uji | RP-01 |
| UAT-36 | Laporan bulanan (AC-7) | Unduh PDF. Persentase respons awal sama dengan hitungan manual, jeda pihak ketiga tampil terpisah, tiket batal dan di luar masa layanan tidak dihitung | RP-02 |
| UAT-37 | Peta lokasi | Peta menampilkan lokasi kiosk dengan warna sesuai kondisi SLA tiketnya. Klik penanda menampilkan ringkasan tiket | MP-01 |
| UAT-38 | Filter peta (AC-8) | Filter kategori KTP reader pada data uji (2 lokasi KTP reader, 1 lokasi MDM). Hanya 2 penanda yang tampil | MP-02 |

## 3. Uji beban kerja helpdesk

Sistem ini tidak boleh membuat helpdesk yang hanya satu orang kewalahan. BRD menetapkan batas beban sebagai syarat go-live: pembuatan tiket cepat ≤ `[x]` menit dan administrasi tiket ≤ `[x]`% jam kerja helpdesk. Bila terlampaui, **fitur dikurangi**, bukan helpdesk yang dituntut lebih cepat. Angka batas diukur saat pilot dan baru pasti setelah kondisi awal terukur.

**Ukur kondisi awal lebih dulu.** Selama 2 minggu sebelum go-live, catat jumlah keluhan per minggu, durasi rata-rata perbaikan remote, dan waktu yang dihabiskan untuk mencatat di Keep. Ini sekaligus menjawab dua pertanyaan terbuka: apakah 15 keluhan itu per minggu atau per bulan, dan berapa menit perbaikan remote.

| ID | Uji | Cara | Lulus bila |
| --- | --- | --- | --- |
| BEB-01 | Waktu tiket cepat | Helpdesk membuat 10 tiket cepat dari kasus perbaikan remote nyata atau rekaan, diukur dari form dibuka sampai tombol Selesai | Median ≤ `[x]` menit |
| BEB-02 | Waktu tiket kunjungan | Helpdesk membuat 5 tiket kunjungan mitra sampai berita acara lengkap dan PDF terbentuk | Rata-rata ≤ `[x]` menit per tiket |
| BEB-03 | Porsi administrasi | Pada minggu pertama pilot, helpdesk mencatat waktu administrasi tiket tiap hari, dibandingkan dengan kondisi awal | Administrasi ≤ `[x]`% jam kerja |
| BEB-04 | Orang kedua | Petugas cadangan menyelesaikan satu tiket cepat dan satu tiket kunjungan hanya dengan SOP singkat, tanpa bantuan | Selesai tanpa bantuan |
| BEB-05 | Keterlambatan input | Pantau selisih waktu laporan dan waktu input selama pilot | Hanya dipantau. Angka acuan `[x]` ditetapkan setelah data terkumpul |

**Saran tindak lanjut bila tidak lulus:** turunkan isian wajib menjadi opsional, isi otomatis dari data unit, atau perluas jalur tiket cepat. Jangan menambah tugas pencatatan helpdesk.

## 4. Pencatatan hasil dan keputusan go/no-go

**Pencatatan.** Setiap skenario dicatat dengan hasil Lulus, Gagal, atau Diblokir, beserta tanggal uji, penguji, dan bukti (tangkapan layar atau catatan singkat). Setiap temuan dicatat sebagai cacat dengan tingkat keparahan sesuai tabel pada Bagian 1.

| Kolom | Isi |
| --- | --- |
| ID skenario | UAT-01 sampai UAT-38, atau BEB-01 sampai BEB-05 |
| Hasil | Lulus / Gagal / Diblokir |
| Penguji dan tanggal | `[nama]`, `[tanggal]` |
| Bukti | Tangkapan layar atau catatan singkat |
| ID cacat dan tingkat keparahan | Kritis / Tinggi / Sedang / Rendah |
| Status perbaikan | Terbuka / Diperbaiki / Diuji ulang / Ditutup |

**Kriteria go/no-go (usulan, perlu persetujuan).**

| Kondisi | Keputusan |
| --- | --- |
| Tidak ada cacat Kritis terbuka, dan semua skenario terkait aturan Must lulus | Syarat untuk Go |
| Cacat Tinggi terbuka | Go hanya bila ada solusi sementara tertulis dan tanggal perbaikan yang disepakati |
| Cacat Sedang dan Rendah | Boleh dibawa ke pilot, dicatat di backlog |
| Uji beban kerja (BEB-01 sampai BEB-04) tidak lulus | No-Go sampai fitur dikurangi dan diuji ulang |
| Skenario SLA (UAT-10 sampai UAT-19) ada yang gagal | No-Go, karena hasilnya dapat menjadi dasar laporan ke klien |

Keputusan dicatat dalam satu halaman: tanggal, ringkasan hasil, daftar cacat terbuka, dan keputusan akhir. Ambang di atas adalah usulan BA dan belum ditetapkan oleh pimpinan.

## 5. Pertanyaan terbuka dan persetujuan

**Pertanyaan terbuka**

1. Angka batas beban kerja (`[x]` menit dan `[x]`%) belum ditetapkan, menunggu pengukuran kondisi awal 2 minggu.
2. Definisi jam kerja (`[jam kerja disepakati]`) memengaruhi UAT-10 sampai UAT-19. Data uji memakai jam ilustrasi sampai disepakati.
3. Siapa yang menjadi petugas cadangan untuk BEB-04.
4. Apakah lingkungan staging sudah tersedia sebelum UAT dimulai.
5. Siapa yang memutuskan Go, dan apakah klien perlu mengetahui hasil UAT.

**Persetujuan**

| Peran | Nama | Tanggal | Tanda tangan |
| --- | --- | --- | --- |
| Business Analyst | `[nama]` | `[tanggal]` | |
| Developer internal | `[nama]` | `[tanggal]` | |
| Direktur | `[nama]` | `[tanggal]` | |
