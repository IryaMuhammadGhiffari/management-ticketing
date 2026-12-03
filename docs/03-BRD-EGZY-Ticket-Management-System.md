# BRD – EGZY Ticket Management System (Keluhan Kiosk Purna-BAST)

6 Nov 2026 · Rizal Fauzi

## Ringkasan eksekutif

EGZY membutuhkan sistem tiket internal yang mengubah setiap keluhan kiosk dari WhatsApp menjadi tiket bernomor. Setiap tiket punya hitungan SLA sesuai PKS, berita acara perbaikan, dan masuk ke laporan bulanan per Bapenda.

Sistem dibangun sendiri (custom build) oleh developer internal dengan bantuan agentic AI. Pilot dijalankan di Kab. Kepulauan Mentawai dan Kota Sawahlunto. Klien tetap melapor lewat WhatsApp. Yang berubah hanya cara EGZY mencatat, mengukur, dan membuktikan layanannya. Bukti ini penting karena kontrak beralih ke skema berlangganan setelah tahun pertama.

BRD ini memuat **70 kebutuhan bisnis aktif**: 36 Must, 26 Should, dan 8 Could. Angka SLA dan beberapa aturan masih berupa placeholder sampai PKS pilot diterima.

| Item | Keterangan |
| --- | --- |
| Versi | 0.4 – Draf untuk review (selaras PKS Bapenda Sumbar, kapasitas helpdesk, mitra lapangan, integrasi MDM) |
| Pemilik dokumen | Business Analyst – [nama] |
| Pemberi persetujuan | Direktur PT EGZY Nusantara Solusi – [nama] |
| Pelaksana | Developer internal – [nama] |
| Dokumen acuan | Project Charter v0.1; Stakeholder, RACI, dan Proses To-Be v0.1; PKS Bapenda Provinsi Sumatera Barat No. 022/210/UPTD.SIPD-Bapenda/2026 (draf contoh) |

Penanda: **Fakta** = dari BA atau dokumen. **Asumsi** = perlu konfirmasi. **Saran** = rekomendasi penyusun. Placeholder ditulis `[...]`.

## 1. Pendahuluan

BRD ini menjadi acuan bersama bagi Direktur, helpdesk, dan developer tentang **apa** yang harus dilakukan sistem. **Bagaimana** sistem dibangun dirinci terpisah di spesifikasi teknis dan backlog.

**1.1 Istilah**

| Istilah | Arti dalam dokumen ini |
| --- | --- |
| BAST | Berita Acara Serah Terima unit kiosk kepada klien |
| Tiket | Catatan satu keluhan untuk satu unit kiosk, dari dilaporkan sampai ditutup |
| PIC klien | Petugas atau operator di Bapenda yang melaporkan keluhan |
| SLA | Batas waktu respons dan penyelesaian sesuai PKS |
| Jeda SLA | Periode ketika hitungan SLA berhenti (menunggu pihak ketiga atau konfirmasi klien) |
| Berita acara perbaikan | Dokumen bukti penyelesaian satu tiket |
| Masa *include* | Tahun pertama kontrak, saat MDM, M2M, dan managed service sudah termasuk harga |
| MDM | Mobile Device Management untuk mengelola perangkat kiosk dari jauh |
| Un-enroll | Kondisi kiosk terlepas dari pengelolaan MDM |
| MoSCoW | Prioritas kebutuhan: Must (wajib MVP), Should (sebaiknya MVP), Could (bila sempat), Won't (tidak di fase ini) |

## 2. Tujuan bisnis dan ruang lingkup

Sistem harus mencatat 100% keluhan, mengukur SLA sesuai PKS, dan menghasilkan bukti layanan. Semua itu tanpa menambah beban helpdesk yang hanya 1 orang. Detail latar belakang ada di Project Charter.

| Kode | Tujuan | Indikator (usulan) |
| --- | --- | --- |
| T1 | Semua keluhan tercatat | 100% laporan WhatsApp punya nomor tiket |
| T2 | SLA terukur sesuai PKS | % tiket memenuhi SLA ≥ [target PKS] |
| T3 | Bukti penyelesaian | 0 tiket selesai tanpa berita acara |
| T4 | Bahan perpanjangan langganan | Laporan bulanan per Bapenda terkirim paling lambat tanggal [x] |
| T5 | Data akar masalah | 100% tiket ditutup dengan kategori dan penyebab |
| T6 | Beban helpdesk terkendali | Input satu tiket ≤ [x] menit |
| T7 | Hambatan terpantau | Peta dan rekap hambatan selalu mutakhir. Tren kategori berulang ditinjau Direktur setiap bulan |

**Fase**

- **Fase 1 – MVP (pilot Sumatera Barat):** semua kebutuhan Must dan Should di Bagian 4.
- **Fase 1b – Rollout Jawa Barat:** sistem yang sama, ditambah impor data unit Jawa Barat.
- **Fase 2:** integrasi WhatsApp otomatis, tiket otomatis dari MDM, dan fitur Could (Bagian 11).

**Di luar lingkup:** produk A10 Plus dan Y10 Pro, portal atau aplikasi untuk klien, stok sparepart, dan penagihan langganan.

### Prinsip desain berdasarkan kapasitas helpdesk

Helpdesk hanya 1 orang, bekerja di jam kerja, dan selain menerima laporan juga memperbaiki sendiri sekitar 70% masalah lewat MDM. Kunjungan lapangan dikerjakan mitra. Karena itu pencatatan tidak boleh lebih berat dari pekerjaan yang dicatat.

1. **Jalur tiket cepat.** Perbaikan remote dicatat dengan dua isian dan satu tombol (TC-01).
2. **Berita acara dua tingkat.** Lengkap hanya untuk kunjungan mitra. Penanganan remote cukup catatan tindakan singkat (TC-02).
3. **Sistem mengisi sendiri.** Data unit, lokasi, riwayat, dan (bila API MDM tersedia) status perangkat terisi otomatis, bukan diketik.
4. **Tidak ada kerja dua kali.** Klien tetap memakai WhatsApp, dan pesan status berupa template siap salin.
5. **Bisa dipakai orang kedua** tanpa pelatihan panjang, untuk petugas cadangan.

**Batas beban (syarat go-live, angka diukur saat pilot):** pembuatan tiket cepat ≤ [x] menit, dan administrasi tiket ≤ [x]% jam kerja helpdesk. Bila terlampaui, fitur dikurangi, bukan helpdesk yang dituntut lebih cepat. Kondisi awal diukur selama 2 minggu sebelum go-live.

## 3. Pengguna dan hak akses

Ada empat peran pengguna di MVP. PIC klien dan pimpinan Bapenda **tidak** login ke sistem. Mereka berinteraksi lewat WhatsApp dan menerima laporan PDF.

| Aksi | Admin sistem | Helpdesk | Direktur | Teknisi / tim MDM |
| --- | --- | --- | --- | --- |
| Kelola pengguna dan peran | Ya | | | |
| Kelola master data (klien, kontrak, lokasi, unit, kategori) | Ya | Ya | Lihat | Lihat |
| Membuat tiket | | Ya | | Ya (temuan saat kunjungan) |
| Triase dan menugaskan | | Ya | Ya | |
| Menyetujui atau menolak penanganan | | | Ya | |
| Mengubah status penanganan dan unggah bukti | | Ya | | Ya (tiket yang ditugaskan) |
| Mengisi berita acara | | | | Ya |
| Menutup dan membuka kembali tiket | | Ya | | |
| Melihat semua tiket | Ya | Ya | Ya | Hanya yang ditugaskan |
| Dashboard dan export laporan | Ya | Ya | Ya | |
| Melihat audit log | Ya | | Ya | |

*Asumsi:* peran Admin sistem dipegang developer internal atau Direktur. Helpdesk memegang peran helpdesk sekaligus Teknisi / tim MDM untuk penanganan remote, jadi kolom Teknisi / tim MDM di tabel dipegang orang yang sama. Mitra lapangan mengerjakan kunjungan tetapi tidak login di MVP: hasil kunjungan dikirim lewat WhatsApp dan diinput helpdesk (form tautan untuk mitra ada di MT-04). Satu orang boleh memegang lebih dari satu peran, termasuk petugas cadangan helpdesk.

## 4. Kebutuhan bisnis

Ada 70 kebutuhan aktif dalam 15 modul. Kebutuhan Must adalah batas minimum pilot boleh go-live. Setiap ID akan diturunkan menjadi user story di backlog developer.

### 4.1 Master data (MD)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| MD-01 | Mengelola data klien (Bapenda): nama, wilayah, kontak PIC, dan nama grup WhatsApp | Must |
| MD-02 | Mengelola kontrak per klien: nomor PKS, masa *include* (mulai–akhir), status berlangganan, dan parameter SLA per prioritas | Must |
| MD-03 | Mengelola lokasi penempatan kiosk per klien: nama lokasi, alamat, kab/kota, provinsi, dan koordinat (latitude/longitude) untuk peta | Must |
| MD-04 | Mengelola unit kiosk: nomor seri, tipe, lokasi, tanggal BAST, versi aplikasi, tanggal akhir masa layanan 1 tahun (PKS Pasal 9 ayat 7), dan status layanan unit (*include* / berlangganan / berakhir). Tiket dari unit di luar masa layanan diberi tanda | Must |
| MD-05 | Impor massal data unit dari file Excel | Should |
| MD-06 | Mengelola kategori, subkategori, dan pihak penanggung jawab (EGZY atau pihak ketiga) | Should |
| MD-07 | Mengelola data teknisi atau tim beserta wilayah tugasnya | Should |
| MD-08 | QR code per unit untuk mengisi nomor seri dengan cepat saat kunjungan | Could |

### 4.2 Pencatatan tiket (TK)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| TK-01 | Membuat tiket dari ponsel dengan isian minimal: unit (cari berdasarkan nomor seri atau lokasi), deskripsi, waktu laporan, dan nama PIC pelapor | Must |
| TK-02 | Nomor tiket dibuat otomatis dan unik, format usulan `TKT-YYMM-0001` | Must |
| TK-03 | Waktu laporan bisa diisi sesuai jam pesan WhatsApp diterima, dan setiap perubahan tercatat di audit log | Must |
| TK-04 | Melampirkan foto, tangkapan layar, atau video pendek dari WhatsApp | Must |
| TK-05 | Peringatan bila unit yang sama masih punya tiket terbuka, untuk mencegah duplikat | Should |
| TK-06 | Menampilkan riwayat tiket unit tersebut saat tiket dibuat | Should |
| TK-07 | Membatalkan tiket duplikat atau salah lapor dengan alasan. Tiket batal tidak masuk hitungan SLA | Must |

### 4.3 Triase (TR)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| TR-01 | Menetapkan kategori, subkategori, dan prioritas tiket | Must |
| TR-02 | Menampilkan status kontrak unit. Unit dengan kontrak berakhir diberi tanda dan diteruskan ke Direktur | Must |
| TR-03 | Menandai penyebab pihak ketiga, sehingga tiket masuk status *Menunggu pihak ketiga* | Digabung ke SLA-03 |
| TR-04 | Saran prioritas otomatis berdasarkan kategori | Should |

### 4.4 Persetujuan (AP)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| AP-01 | Mengajukan persetujuan untuk penanganan berbiaya atau kunjungan, disertai alasan dan estimasi biaya | Must |
| AP-02 | Direktur menyetujui atau menolak dari ponsel dengan catatan. Nama dan waktu persetujuan tercatat | Must |
| AP-03 | Notifikasi ke Direktur saat ada permintaan persetujuan (dalam aplikasi atau email) | Should |

### 4.5 Penugasan dan penanganan (PN)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| PN-01 | Menugaskan tiket ke teknisi atau tim MDM. Satu tiket punya satu penanggung jawab aktif | Must |
| PN-02 | Mencatat jenis penanganan: remote (MDM) atau kunjungan lapangan | Must |
| PN-03 | Mencatat log progres dengan stempel waktu | Should |
| PN-04 | Mencatat hasil kunjungan mitra: nama mitra, waktu tiba dan selesai, tindakan, dan foto. Diinput helpdesk dari laporan WhatsApp mitra | Must |
| PN-05 | Mencatat sparepart yang dipakai (teks bebas, bukan manajemen stok) | Could |

### 4.6 SLA (SLA)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| SLA-01 | Menghitung waktu respons awal (target kontrak 2 jam kerja, PKS Pasal 9 ayat 2) dan waktu pemulihan (metrik pantau; PKS Pasal 9 ayat 3 hanya menyebut "waktu yang wajar"), per tiket | Must |
| SLA-02 | Jeda otomatis saat status *Menunggu pihak ketiga* dan *Selesai – menunggu konfirmasi*. Total durasi jeda tercatat | Must |
| SLA-03 | Jeda pihak ketiga wajib disertai pihak penyebab, keterangan, dan minimal satu bukti | Must |
| SLA-04 | Indikator sisa waktu SLA (aman / mendekati / terlewat) di daftar tiket | Must |
| SLA-05 | Peringatan ke helpdesk saat sisa waktu SLA di bawah [x]% | Should |
| SLA-06 | Hitungan SLA memakai jam kerja helpdesk, dikonfigurasi per kontrak dalam zona waktu WIB beserta hari libur. PKS menyebut "jam kerja" (Pasal 9 ayat 2) tanpa mendefinisikannya, sehingga jam kerja perlu ditegaskan lewat berita acara atau adendum `[jam kerja disepakati]`. Laporan di luar jam kerja dihitung mulai jam kerja berikutnya | Must |

### 4.7 Berita acara (BA)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| BA-01 | Tiket yang ditangani lewat kunjungan mitra tidak bisa berstatus Selesai sebelum berita acara kunjungan terisi. Penanganan remote cukup catatan tindakan singkat (TC-02) | Must |
| BA-02 | Isi berita acara mengikuti Bagian 8 | Must |
| BA-03 | Menghasilkan PDF berita acara dengan nomor otomatis dan kop EGZY | Must |
| BA-04 | Konfirmasi PIC: tanda tangan di layar ponsel saat kunjungan, atau unggah bukti konfirmasi WhatsApp untuk penanganan remote | Should |

### 4.8 Notifikasi WhatsApp (NT)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| NT-01 | Setiap perubahan status menghasilkan template pesan siap salin: nomor tiket, unit, lokasi, status, dan langkah berikutnya | Must |
| NT-02 | Tombol salin dan buka WhatsApp langsung dari ponsel | Should |
| NT-03 | Template pesan bisa diubah oleh admin | Should |

### 4.9 Penutupan (TT)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| TT-01 | Menutup tiket setelah konfirmasi PIC. Kategori, penyebab, dan pihak penanggung jawab penyebab (EGZY / Bapenda / pihak ketiga / force majeure) wajib terisi, sebagai dasar menghitung downtime yang diperhitungkan (PKS Pasal 1 ayat 9) | Must |
| TT-02 | Tutup otomatis setelah [x] hari tanpa respons PIC | Should |
| TT-03 | Membuka kembali tiket dalam [x] hari dengan nomor yang sama, dan jumlah *reopen* tercatat | Should |

### 4.10 Dashboard dan laporan (RP)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| RP-01 | Dashboard tiket terbuka per status dan per klien, serta tiket yang mendekati atau melewati SLA | Must |
| RP-02 | Laporan SLA bulanan per Bapenda dalam PDF, isi mengikuti Bagian 8 | Must |
| RP-03 | Export data tiket ke Excel dengan filter periode dan klien | Should |
| RP-04 | Rekap akar masalah per kategori dan per unit (unit paling sering bermasalah) | Should |
| RP-05 | Grafik tren tiket bulanan | Could |
| RP-06 | Laporan beban kerja per teknisi | Could |
| RP-07 | Laporan evaluasi tahunan per klien (ringkasan SLA, downtime yang diperhitungkan, akar masalah) untuk evaluasi berkala PKS Pasal 6 ayat 2 | Should |

### 4.11 Audit dan kontrol (AU)

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| AU-01 | Audit log semua perubahan: siapa, kapan, nilai sebelum dan sesudah | Must |
| AU-02 | Tiket tidak bisa dihapus, hanya dibatalkan | Must |
| AU-03 | Delegasi akses helpdesk sementara ke petugas cadangan | Should |

### 4.12 Peta dan monitoring hambatan (MP)

Modul ini mengubah data tiket menjadi alat pantau. Di mana hambatan terjadi, jenis apa yang paling sering, dan apakah hambatan berulang (misalnya MDM *un-enroll* setelah MDM diperbaiki) benar-benar menurun.

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| MP-01 | Peta interaktif seluruh lokasi kiosk. Warna penanda menunjukkan kondisi: normal (tanpa tiket terbuka), ada tiket terbuka, ada tiket melewati SLA | Must |
| MP-02 | Filter peta dan rekap berdasarkan kategori dan subkategori hambatan, klien, provinsi/kab-kota, prioritas, status, dan periode | Must |
| MP-03 | Klik penanda menampilkan ringkasan lokasi/unit: tiket terbuka, riwayat tiket, kategori terbanyak, dan status kontrak | Should |
| MP-04 | Tabel peringkat hambatan yang bisa diurutkan per kolom: jumlah per kategori, lokasi/unit paling bermasalah, rata-rata waktu penyelesaian | Should |
| MP-05 | Grafik tren jumlah tiket per kategori (mingguan/bulanan) untuk memantau hambatan berulang | Should |
| MP-06 | Tampilan sebaran (cluster atau heatmap) berdasarkan jumlah tiket dalam periode terpilih | Should |
| MP-07 | Gambar peta dan rekap hambatan otomatis masuk ke laporan bulanan per Bapenda | Could |

### 4.13 Tiket cepat dan catatan tindakan (TC)

Sekitar 70% masalah selesai lewat remote. Jalur ini harus lebih ringan daripada mencatat di Google Keep. Kalau di tengah penanganan ternyata butuh kunjungan mitra, tiket cepat dinaikkan ke alur penuh tanpa input ulang.

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| TC-01 | Jalur tiket cepat untuk penanganan remote: dua isian (unit dan jenis masalah), waktu laporan terisi jam sekarang (bisa diubah), dan satu tombol Selesai yang langsung memindahkan tiket ke status Selesai – menunggu konfirmasi | Must |
| TC-02 | Catatan tindakan singkat sebagai pengganti berita acara penuh untuk penanganan remote: pilihan tindakan (restart, re-enroll, push aplikasi, lainnya), catatan opsional, dan lampiran tangkapan layar MDM | Must |

### 4.14 Mitra lapangan (MT)

Kunjungan lapangan dikerjakan mitra eksternal. EGZY tetap bertanggung jawab kepada klien, jadi keterlambatan mitra **tidak** menghentikan SLA EGZY. Perjanjian dengan mitra sebaiknya sejalan dengan SLA di PKS `[perlu dicek: perjanjian mitra]`.

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| MT-01 | Mengelola data mitra: nama, wilayah (kab/kota), dan kontak penanggung jawab | Must |
| MT-02 | Menugaskan tiket ke mitra: sistem membuat template pesan WhatsApp berisi unit, lokasi, kontak PIC klien, masalah, dan riwayat tiket unit. Penugasan dan waktunya tercatat | Must |
| MT-03 | Mencatat waktu respons dan waktu kunjungan mitra untuk evaluasi mitra | Should |
| MT-04 | Mitra mengisi hasil kunjungan langsung lewat tautan form tanpa akun, dengan foto dan tanda tangan PIC | Could |

Di MVP, hasil kunjungan dikirim mitra lewat WhatsApp dan dicatat helpdesk (PN-04).

*Fakta PKS Sumbar:* Pasal 4 ayat 2 huruf h melarang PIHAK KEDUA mengalihkan sebagian atau seluruh pekerjaan kepada pihak lain tanpa persetujuan tertulis PIHAK PERTAMA. *Saran:* sebelum mitra lapangan beroperasi di Sumbar, minta persetujuan tertulis (atau adendum menurut Pasal 13). Perlu ditinjau legal atau pimpinan.

### 4.15 Integrasi MDM (IN) – bersyarat

EGZY memiliki produk MDM untuk me-remote seluruh kiosk. *Asumsi:* MDM menyediakan API atau webhook, belum dikonfirmasi. Karena bersyarat, seluruh kebutuhan di modul ini berprioritas Should atau Could. Prioritas naik ke Must bila API terkonfirmasi, karena data unit yang terisi otomatis mengurangi input helpdesk. TMS tetap harus berfungsi penuh bila MDM tidak tersedia.

*Fakta PKS Sumbar:* MDM berbentuk On-Premise di lingkungan server milik PIHAK PERTAMA (Pasal 3 ayat 1 dan Pasal 4 ayat 1 huruf a), dan tidak boleh mengakses data layanan (Pasal 1 ayat 2). *Dampak:* TMS hanya mengambil metadata perangkat (status, versi, heartbeat), bukan data transaksi. Keterjangkauan jaringan dari TMS ke MDM On-Premise belum tentu tersedia, sehingga IN-01 sampai IN-05 tetap bersyarat sampai ada jawaban teknis.

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| IN-01 | Sinkron data unit dari MDM: nomor seri, model, dan versi aplikasi | Should |
| IN-02 | Mengambil koordinat GPS perangkat dari MDM untuk peta, bila tersedia | Should |
| IN-03 | Menampilkan status online dan *last seen* di tiket dan di peta | Should |
| IN-04 | Draf tiket proaktif dari event MDM (offline lama, un-enroll, aplikasi crash), dikonfirmasi helpdesk sebelum menjadi tiket. SLA kontrak tidak berjalan kecuali klien juga melapor | Could |
| IN-05 | Log tindakan remote dari MDM otomatis menjadi catatan tindakan (TC-02) | Could |

## 5. Kategori masalah dan tanggung jawab

Kategori awal disusun dari komponen bundling kiosk di company profile EGZY dan keluhan berulang dari BA (MDM *un-enroll*, KTP reader). Kolom tanggung jawab menentukan apakah SLA EGZY boleh dijeda.

| Kategori | Subkategori (awal) | Tanggung jawab | SLA |
| --- | --- | --- | --- |
| Perangkat keras | KTP reader, printer, barcode scanner, contactless card reader, kamera, layar/sentuh, UPS, router, terminal PDU | EGZY (sesuai garansi/kontrak) [rujuk dokumen pengadaan, PKS Pasal 7 ayat 2] | Berjalan |
| MDM | Un-enroll, aplikasi gagal di-update, perangkat tidak terpantau | EGZY | Berjalan |
| Jaringan dan M2M | Kartu SIM/kuota M2M, mobile router, kabel LAN | EGZY bila M2M termasuk kontrak (PKS Sumbar tidak menyebut M2M, rujuk dokumen pengadaan). Jaringan milik klien = pihak ketiga | Tergantung penyebab |
| Aplikasi kiosk | Error, hang, tampilan tidak sesuai | EGZY | Berjalan |
| Transaksi | Gagal bayar, gangguan host Bank Nagari, ERI Korlantas, atau Jasa Raharja | Pihak ketiga (bank) bila terbukti dari host | Jeda dengan bukti |
| Listrik | Padam, instalasi listrik lokasi | Pihak ketiga / klien | Jeda dengan bukti |
| Penggunaan / non-teknis | Salah pakai, kerusakan fisik atau vandalisme | Dinilai per kasus, dapat ditagihkan [rujuk PKS] | Dinilai Direktur |
| Permintaan layanan | Pelatihan operator, pindah lokasi, perubahan tampilan | Bukan gangguan | Tidak dihitung SLA gangguan |

*Saran:* kategori ditinjau ulang setelah 3 bulan berjalan memakai data tiket sesungguhnya. Batas tanggung jawab tiap kategori wajib dicocokkan dengan pasal lingkup managed service di PKS sebelum go-live.

## 6. Prioritas tiket dan SLA

Berdasarkan PKS Bapenda Provinsi Sumatera Barat (draf contoh), **satu-satunya SLA berangka adalah respons awal 2 jam kerja** (Pasal 9 ayat 2). Penyelesaian hanya "waktu yang wajar" (Pasal 9 ayat 3), dan PKS tidak mencantumkan target availability maupun denda. Waktu pemulihan tetap dicatat sebagai metrik pantau. Definisi prioritas di bawah adalah usulan internal. Kontrak daerah lain perlu dicek, karena PKS-nya diperkirakan serupa.

| Prioritas | Definisi (usulan) | Contoh | Target respons | Target penyelesaian |
| --- | --- | --- | --- | --- |
| P1 – Kritis | Kiosk tidak bisa melayani transaksi sama sekali | Kiosk mati, aplikasi tidak bisa dibuka, un-enroll sehingga tidak bisa dipakai | 2 jam kerja (PKS Pasal 9 ayat 2) | Tidak diperjanjikan ("waktu yang wajar", Pasal 9 ayat 3). Target internal [x], tidak ditampilkan ke klien |
| P2 – Tinggi | Sebagian fungsi utama terganggu, transaksi masih mungkin lewat jalur lain | KTP reader rusak, printer tidak mencetak | 2 jam kerja (PKS Pasal 9 ayat 2) | Tidak diperjanjikan (Pasal 9 ayat 3). Target internal [x], tidak ditampilkan ke klien |
| P3 – Normal | Gangguan kecil, layanan tetap berjalan | Kamera, tampilan, kabel | 2 jam kerja (PKS Pasal 9 ayat 2) | Tidak diperjanjikan (Pasal 9 ayat 3). Target internal [x], tidak ditampilkan ke klien |
| P4 – Permintaan | Bukan gangguan | Pelatihan, pindah lokasi | Disepakati per kasus | Disepakati per kasus |

**Aturan hitung SLA**

1. Waktu mulai = waktu pesan WhatsApp diterima, bukan waktu tiket diinput. Laporan di luar jam kerja helpdesk mulai dihitung pada jam kerja berikutnya (PKS tidak mendefinisikan jam kerja, lihat SLA-06).
2. Respons tercapai saat tiket pertama kali berpindah dari *Baru* ke *Triase* dan pesan status pertama dikirim ke grup WhatsApp.
3. Waktu pemulihan (metrik pantau, bukan target kontrak) tercapai saat tiket masuk status *Selesai – menunggu konfirmasi*.
4. Durasi jeda pihak ketiga dikurangkan dari waktu penyelesaian.
5. Tiket yang dibuka kembali melanjutkan hitungan dari sisa waktu sebelumnya (usulan, perlu dikonfirmasi dengan PKS).
6. Tiket dari unit yang masa layanan 1 tahunnya berakhir tidak dihitung dalam SLA kontrak (PKS Pasal 9 ayat 7–9), tetapi tetap dicatat.
7. Waktu mulai SLA dihitung dari pesan di grup WhatsApp hanya jika WhatsApp telah disepakati tertulis sebagai media laporan resmi (PKS Pasal 9 ayat 2 dan Pasal 11). Kesepakatan ini perlu didokumentasikan sebelum go-live.

## 7. Model data konseptual

Tiket adalah pusat data. Setiap tiket menunjuk ke satu unit kiosk, dan dari unit itulah sistem mengetahui klien, lokasi, kontrak, dan aturan SLA yang berlaku. Model ini masih konseptual. Developer akan menurunkannya menjadi skema database.

*[Diagram model data konseptual · 12 entitas ada di dokumen aslinya. Rincian atribut dan relasi ada di Spesifikasi Model Data dan Status.]*

Relasi utama: satu klien punya banyak lokasi dan kontrak. Satu lokasi punya banyak unit. Satu unit punya banyak tiket. Satu tiket punya satu berita acara, serta banyak riwayat status, jeda, lampiran, dan persetujuan.

## 8. Output dokumen

Sistem menghasilkan dua dokumen resmi: berita acara perbaikan untuk setiap tiket, dan laporan SLA bulanan untuk setiap Bapenda. Laporan bulanan adalah bukti utama saat klien memutuskan lanjut berlangganan.

Berita acara dibuat dua tingkat. Tingkat penuh di 8.1 wajib untuk kunjungan mitra. Penanganan remote cukup *catatan tindakan* singkat (TC-02), yang tetap masuk laporan bulanan.

**8.1 Berita acara perbaikan (per tiket)**

- Nomor berita acara, nomor tiket, dan tanggal
- Klien, lokasi, unit (nomor seri)
- Keluhan sesuai laporan dan waktu laporan
- Penyebab dan kategori
- Tindakan yang dilakukan, jenis penanganan (remote atau kunjungan), dan sparepart bila ada
- Waktu mulai dan selesai penanganan, serta durasi jeda pihak ketiga bila ada
- Foto sebelum dan sesudah
- Nama pelaksana (helpdesk atau mitra), serta nama dan konfirmasi PIC klien (tanda tangan atau bukti WhatsApp)

**8.2 Laporan SLA bulanan (per Bapenda)**

- Ringkasan: jumlah tiket masuk, selesai, dan masih terbuka
- % tiket memenuhi SLA respons dan penyelesaian, per prioritas
- Rata-rata waktu respons dan penyelesaian
- Rekap per kategori dan unit yang paling sering bermasalah
- Daftar gangguan pihak ketiga beserta durasi jeda dan buktinya
- Lampiran daftar tiket dan nomor berita acara
- Lembar pengesahan: disusun helpdesk, disetujui Direktur

Format kop, logo, dan penomoran mengikuti tata naskah EGZY [contoh template akan diberikan].

## 9. Kebutuhan non-fungsional

Ada tiga syarat yang paling menentukan: sistem nyaman dipakai dari ponsel, data tidak hilang, dan akses terkendali. Angka di bawah adalah usulan yang wajar untuk skala pilot dan masih bisa disesuaikan.

| Kode | Aspek | Kebutuhan (usulan) |
| --- | --- | --- |
| NF-01 | Kemudahan pakai | Tampilan responsif untuk ponsel. Pembuatan tiket cukup dari satu layar. Bahasa Indonesia |
| NF-02 | Kinerja | Halaman utama dan daftar tiket terbuka dalam ≤ 3 detik pada koneksi seluler normal |
| NF-03 | Ketersediaan | Target uptime [x]% di jam operasional. Pemeliharaan terjadwal di luar jam layanan klien |
| NF-04 | Keamanan akses | Login per pengguna (tanpa akun bersama), kata sandi kuat, 2FA untuk Direktur dan Admin, sesi otomatis berakhir |
| NF-05 | Keamanan data | HTTPS, kata sandi di-hash, hak akses per peran, lampiran hanya bisa diakses pengguna sah |
| NF-06 | Perlindungan data pribadi | Data pribadi minimal (nama dan nomor PIC). Selaras UU No. 27 Tahun 2022 tentang PDP, perlu ditinjau legal |
| NF-07 | Cadangan data | Backup database dan lampiran harian otomatis, disimpan di lokasi terpisah. Uji pemulihan minimal [x] kali per tahun |
| NF-08 | Retensi | Tiket dan berita acara disimpan minimal selama masa kontrak ditambah [x] tahun |
| NF-09 | Waktu | Semua stempel waktu dalam WIB (Jawa Barat dan Sumatera Barat sama-sama WIB) |
| NF-10 | Skalabilitas | Mampu menampung seluruh unit Jawa Barat dan Sumatera Barat beserta pertumbuhannya tanpa perubahan arsitektur |
| NF-11 | Pemeliharaan | Kode di repositori milik perusahaan, terdokumentasi, dan memakai stack yang umum (usulan: Laravel) |
| NF-12 | Kepemilikan | Seluruh kode dan data milik PT EGZY Nusantara Solusi. Tidak menyalin kode berlisensi GPL/AGPL |
| NF-13 | Peta | Peta dasar dipilih saat desain teknis: OpenStreetMap (gratis, tunduk pada kebijakan pemakaian tile) atau layanan peta berbayar. Peta tetap terbaca di ponsel. Koordinat seluruh lokasi pilot wajib lengkap sebelum go-live |
| NF-14 | Batas data layanan | TMS dan integrasi MDM tidak menyimpan data wajib pajak atau data transaksi (NIK, plat nomor, nominal). Foto dan lampiran tiket tidak boleh memuat data tersebut. Sejalan dengan PKS Pasal 1 ayat 2, Pasal 4 ayat 2 huruf e–f, dan Pasal 8 ayat 7. Data tiket dihapus atau dikembalikan saat PKS berakhir sesuai ketentuan |

## 10. Kriteria penerimaan bisnis

Sembilan skenario di bawah wajib lulus UAT sebelum go-live pilot. Ketujuh skenario pertama mewakili aturan yang melindungi posisi EGZY. Kriteria rinci untuk kebutuhan lain akan ditulis di backlog.

| # | Skenario | Diberikan | Ketika | Maka | Acuan |
| --- | --- | --- | --- | --- | --- |
| AC-1 | Tiket tanpa unit | Helpdesk mengisi form tiket | Unit kiosk tidak dipilih | Tiket tidak bisa disimpan dan muncul pesan wajib pilih unit | TK-01 |
| AC-2 | Input terlambat | Pesan WA diterima 08.10, tiket diinput 09.00 | Waktu laporan diisi 08.10 | SLA dihitung dari 08.10, dan perubahan waktu tercatat di audit log | TK-03, SLA-01 |
| AC-3 | Jeda pihak ketiga | Tiket P1 sedang berjalan | Status diubah ke *Menunggu pihak ketiga* tanpa bukti | Perubahan ditolak. Dengan bukti, hitungan SLA berhenti dan durasi jeda tercatat | SLA-02, SLA-03 |
| AC-4 | Kunjungan selesai tanpa berita acara | Tiket kunjungan mitra sedang dikerjakan | Helpdesk memilih *Selesai* tanpa berita acara kunjungan | Ditolak, dan sistem membuka form berita acara | BA-01 |
| AC-5 | Kontrak berakhir | Unit berstatus kontrak berakhir | Tiket dibuat untuk unit itu | Muncul tanda kontrak berakhir, tiket diteruskan ke Direktur, dan tidak masuk SLA kontrak | TR-02 |
| AC-6 | Buka kembali | Tiket ditutup 3 hari lalu dan batas *reopen* [x] hari | Keluhan sama dilaporkan lagi | Tiket lama dibuka kembali dengan nomor sama, dan jumlah *reopen* bertambah 1 | TT-03 |
| AC-7 | Laporan bulanan | Ada tiket selesai, terlewat SLA, dan jeda pihak ketiga dalam satu bulan | Laporan diunduh | Angka % SLA sama dengan perhitungan manual dari data tiket, dan jeda pihak ketiga tampil terpisah | RP-02 |
| AC-8 | Filter peta hambatan | Ada tiket terbuka kategori KTP reader di 2 lokasi dan MDM di 1 lokasi | Peta difilter kategori KTP reader | Hanya 2 penanda lokasi KTP reader yang tampil, warnanya sesuai kondisi SLA, dan klik penanda menampilkan ringkasan tiketnya | MP-01, MP-02, MP-03 |
| AC-9 | Tiket cepat | Helpdesk menyelesaikan masalah lewat MDM | Mengisi unit dan jenis masalah lalu menekan Selesai | Tiket tersimpan dengan waktu laporan terisi, catatan tindakan tercatat, status *Selesai – menunggu konfirmasi*, tanpa berita acara penuh | TC-01, TC-02 |

## 11. Fase 2 dan integrasi

Tidak ada integrasi eksternal yang wajib di MVP, supaya pilot tidak bergantung pada pihak lain. Pengecualiannya integrasi MDM (Bagian 4.15), yang bersyarat pada ketersediaan API MDM. Fase 2 baru dimulai setelah pilot stabil.

| Item | Manfaat | Prasyarat sebelum dikerjakan |
| --- | --- | --- |
| Kirim status otomatis ke grup WhatsApp | Helpdesk tidak perlu menyalin pesan | Verifikasi apakah WhatsApp Business API resmi mendukung grup, berikut biayanya. Gateway tidak resmi tidak disarankan karena risiko nomor diblokir |
| Terima laporan langsung dari WhatsApp ke draf tiket | Input lebih cepat | Sama seperti di atas, ditambah nomor WhatsApp bisnis resmi |
| Tiket otomatis dari MDM (kiosk offline, un-enroll) | Masalah terdeteksi sebelum klien melapor | Dokumentasi API atau webhook MDM. Aturan agar tidak terjadi tiket ganda |
| Portal status untuk klien | Klien bisa memantau sendiri | Hanya bila klien memintanya. Sementara cukup lewat WhatsApp |
| Stok sparepart | Kontrol biaya | Data stok dan proses gudang |

## 12. Asumsi, risiko, pertanyaan terbuka, dan persetujuan

BRD ini bisa disetujui sebagai dasar desain. Namun angka SLA, batas hari, dan lingkup tanggung jawab baru final setelah PKS pilot diterima. Risiko lengkap ada di Project Charter.

**Asumsi yang dipakai**

- Persetujuan Direktur hanya untuk penanganan berbiaya atau kunjungan.
- Status internal EGZY dan keterlambatan mitra tidak menghentikan SLA.
- Klien dan mitra tidak login ke sistem di MVP.
- Helpdesk sekaligus menangani perbaikan remote (sekitar 70% masalah). Kunjungan lapangan dikerjakan mitra eksternal.
- Layanan helpdesk hanya di jam kerja, dan SLA dihitung dalam jam kerja `[sesuai PKS]`.

**Pertanyaan terbuka**

- [ ] PKS Jawa Barat dan daerah lain: apakah isinya sama dengan PKS Bapenda Sumbar (SLA hanya respons awal 2 jam kerja)? Untuk pilot Mentawai dan Sawahlunto, pihak kontraknya Bapenda Provinsi atau Pemkab/Pemkot?
- [ ] Jam kerja helpdesk (hari dan jam). PKS Pasal 9 ayat 2 menyebut "jam kerja" tanpa definisi, jadi perlu ditegaskan lewat berita acara atau adendum (Pasal 13).
- [ ] Total unit BAST: 65 atau 80? Berapa unit di lokasi pilot?
- [ ] Rata-rata 15 keluhan itu per minggu atau per bulan? Berapa menit rata-rata perbaikan remote?
- [ ] Batas hari untuk tutup otomatis dan *reopen*.
- [ ] Berita acara kunjungan: tanda tangan PIC wajib, atau cukup bukti WhatsApp? Diisi mitra atau helpdesk?
- [ ] Penanganan unit setelah masa layanan 1 tahun berakhir: dilayani berbayar atau ditolak? (PKS Pasal 9 ayat 8–9: EGZY tidak wajib melayani jika layanan tidak dilanjutkan.)
- [ ] Siapa mitra kunjungan di tiap wilayah? Apakah perjanjian dengan mitra sejalan dengan SLA PKS (waktu respons, biaya, tanggung jawab)?
- [ ] Siapa petugas cadangan helpdesk, mengingat helpdesk juga memperbaiki sendiri?
- [ ] Template kop dan penomoran dokumen resmi EGZY.
- [ ] Apakah koordinat setiap lokasi kiosk sudah tersedia (dari data BAST, survei, atau MDM)?
- [ ] Peta hambatan hanya untuk internal EGZY, atau nanti juga ditampilkan ke klien?
- [ ] MDM: ada API atau webhook? Apakah mencatat GPS dan status periferal (printer, KTP reader)? Seberapa sering kiosk mengirim *heartbeat*? Apakah log tindakan remote bisa diambil?
- [ ] Izin mitra lapangan: PKS Pasal 4 ayat 2 huruf h melarang pengalihan pekerjaan tanpa persetujuan tertulis PIHAK PERTAMA. Apakah sudah ada surat persetujuan untuk mitra? (perlu tinjauan legal)
- [ ] Media komunikasi: apakah grup WhatsApp sudah disepakati tertulis sebagai media laporan resmi (PKS Pasal 9 ayat 2 dan Pasal 11)?
- [ ] Garansi dan M2M: bagaimana ketentuannya di dokumen pengadaan (PKS Pasal 7 ayat 2)? PKS tidak menyebut keduanya.
- [ ] MDM On-Premise di server PIHAK PERTAMA (Pasal 3 ayat 1): apakah TMS bisa mengaksesnya, lewat VPN atau push dari sisi MDM?

**Persetujuan**

| Peran | Nama | Tanda tangan | Tanggal |
| --- | --- | --- | --- |
| Disusun oleh (Business Analyst) | [nama] | | |
| Ditinjau oleh (Developer internal) | [nama] | | |
| Disetujui oleh (Direktur) | [nama] | | |
