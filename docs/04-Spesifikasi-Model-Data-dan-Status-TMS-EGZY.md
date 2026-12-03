# Spesifikasi Model Data dan Status – TMS EGZY

12 Nov 2026 · Rizal Fauzi

Dokumen ini menurunkan BRD v0.4 dan FRS (36 user story) menjadi spesifikasi data dan status yang siap dipakai developer untuk membuat skema database dan alur status. Isinya belum berupa skema SQL: tipe data dan indeks diputuskan developer saat desain teknis.

**Acuan:** BRD v0.4 (Bagian 4 sampai 7), FRS MVP, Stakeholder/RACI/To-Be v0.1, dan PKS Bapenda Provinsi Sumatera Barat No. 022/210/UPTD.SIPD-Bapenda/2026 (draf contoh).

**Penanda:** **Fakta** = dari BRD, FRS, atau PKS. **Asumsi** = perlu konfirmasi. **Saran** = rekomendasi BA. Angka yang belum diketahui ditulis `[x]`. Finalisasi aspek hukum dan privasi perlu ditinjau legal atau pimpinan.

## 1. Entitas dan atribut

Ada 14 entitas: 12 dari model data BRD (Bagian 7), ditambah Mitra dan Audit log. Tiket adalah pusat data, dan dari unit kiosk sistem mengetahui klien, lokasi, kontrak, dan aturan SLA. Kolom Wajib: **Ya** = harus terisi saat tiket dibuat, **Tutup** = harus terisi sebelum ditutup, **Auto** = diisi sistem. Triase dan Dikerjakan = harus terisi sebelum masuk status itu.

### 1.1 Tiket

| Atribut | Wajib | Keterangan |
| --- | --- | --- |
| nomor_tiket | Auto | Unik, format penomoran `[x]` (usulan: tahun-urut) |
| unit_id | Ya | Pilih dari daftar unit. Klien, lokasi, dan kontrak turun otomatis |
| waktu_laporan | Ya | Waktu pesan WhatsApp diterima, **bukan** waktu input. Titik awal SLA respons (BRD Bagian 6, aturan 1) |
| waktu_input | Auto | Waktu tiket dibuat di sistem, untuk mengukur keterlambatan input |
| pelapor_nama, pelapor_kontak | Ya | PIC atau operator klien. Data pribadi minimal (NF-06) |
| jalur | Ya | `cepat` atau `lengkap`. Tiket cepat memakai isian minimal (TC-01, TC-02) |
| kategori_id, subkategori | Triase | Dari master kategori. Tiket cepat boleh memakai kategori default |
| prioritas | Triase | P1 Kritis, P2 Tinggi, P3 Normal, P4 Permintaan |
| status | Auto | Salah satu dari 8 status (Bagian 3) |
| jenis_penanganan | Triase | `remote_mdm` atau `kunjungan_mitra` |
| penanggung_jawab | Dikerjakan | Satu penanggung jawab aktif: helpdesk atau satu mitra (US-PN-01) |
| deskripsi | Ya | Keluhan singkat. Tanpa data wajib pajak (NF-14) |
| penyebab | Tutup | Teks atau pilihan dari subkategori |
| pihak_penyebab | Tutup | `egzy`, `bapenda`, `pihak_ketiga`, atau `force_majeure`. Dasar downtime yang diperhitungkan (PKS Pasal 1 ayat 9) |
| waktu_respons_awal | Auto | Terisi saat tiket pertama berpindah ke Triase dan pesan status pertama dikirim |
| waktu_selesai | Auto | Terisi saat masuk status Selesai – menunggu konfirmasi |
| waktu_ditutup | Auto | Terisi saat Ditutup atau Dibatalkan |
| jumlah_reopen | Auto | Bertambah setiap tiket dibuka kembali (Should) |
| sumber | Auto | `whatsapp_manual` (MVP) atau `mdm_proaktif` (jika integrasi tersedia, IN-01..05) |
| dalam_masa_layanan | Auto | Turunan dari status layanan unit. Tiket di luar masa layanan diberi tanda |
| dihitung_sla | Auto | Turunan: kontrak aktif, unit dalam masa layanan, bukan batal, dan bukan permintaan P4 |

### 1.2 Unit kiosk

| Atribut | Wajib | Keterangan |
| --- | --- | --- |
| nomor_seri | Ya | Unik |
| tipe | Ya | Contoh dari company profile: EGZY P10 MAX, A10 PLUS, Y10 PRO. Daftar tipe dikelola Admin |
| lokasi_id | Ya | Lokasi penempatan |
| tanggal_bast | Ya | Dasar menghitung masa layanan |
| tanggal_akhir_layanan | Ya | Usulan: tanggal BAST + 1 tahun (PKS Pasal 9 ayat 7), bisa dikoreksi Admin |
| status_layanan | Auto | `include`, `berlangganan`, atau `berakhir`, dihitung dari tanggal akhir layanan dan kontrak |
| versi_aplikasi | Opsional | Diisi manual, atau dari MDM bila integrasi tersedia |
| id_mdm | Opsional | Penghubung ke perangkat di MDM (IN-01) |

**Asumsi:** masa layanan 1 tahun dihitung sejak BAST. PKS Pasal 9 ayat 7 menyebut "serah terima dan/atau mulai beroperasinya", jadi tanggal mulai perlu dikonfirmasi per klien.

### 1.3 Kontrak

| Atribut | Wajib | Keterangan |
| --- | --- | --- |
| klien_id | Ya | Satu klien bisa punya lebih dari satu kontrak |
| nomor_pks | Ya | Dari dokumen, jangan diketik dari ingatan |
| berlaku_mulai, berlaku_sampai | Ya | PKS Sumbar: 3 tahun sejak 10 Juli 2026 (Pasal 6 ayat 1) |
| respons_awal_jam_kerja | Ya | Sumbar: 2 (Pasal 9 ayat 2). Satu-satunya SLA berangka di PKS |
| target_penyelesaian_internal | Opsional | Bersifat internal, tidak ditampilkan ke klien. PKS hanya menyebut "waktu yang wajar" (Pasal 9 ayat 3) |
| jadwal_jam_kerja | Ya | Hari dan jam, `[disepakati]`. PKS menyebut "jam kerja" tanpa definisi |
| hari_libur | Opsional | Daftar tanggal, dipakai penghitung SLA |
| basis_hitung | Ya | `jam_kerja` (default) atau `kalender` |
| masa_layanan_bulan | Ya | Default 12 (Pasal 9 ayat 7) |
| media_komunikasi | Ya | Nama grup WhatsApp resmi dan bukti kesepakatan tertulis (Pasal 9 ayat 2, Pasal 11) |

### 1.4 Jeda SLA

| Atribut | Wajib | Keterangan |
| --- | --- | --- |
| tiket_id | Ya | Tiket yang dijeda |
| jenis | Ya | `pihak_ketiga` atau `menunggu_konfirmasi`. Hanya dua jenis ini yang menghentikan SLA |
| pihak_penyebab | Ya (pihak_ketiga) | Contoh: Bank Nagari, ERI Korlantas, Jasa Raharja, listrik lokasi, jaringan klien |
| keterangan | Ya (pihak_ketiga) | Penjelasan singkat |
| bukti | Ya (pihak_ketiga) | Minimal satu lampiran. Pasal 9 ayat 4–5 PKS jadi dasar jeda |
| waktu_mulai, waktu_selesai | Auto | Jeda terbuka sampai status berganti |
| durasi_jam_kerja | Auto | Dihitung dengan jadwal kontrak, bukan jam kalender |
| dibuat_oleh | Auto | Pengguna dan stempel waktu |

### 1.5 Berita acara

| Atribut | Wajib | Keterangan |
| --- | --- | --- |
| tiket_id | Ya | Satu tiket, satu berita acara |
| tingkat | Ya | `lengkap` (kunjungan mitra) atau `catatan_tindakan` (remote). Dua tingkat agar helpdesk tidak kewalahan |
| nomor | Auto | Format `[x]`, hanya untuk tingkat lengkap |
| tindakan, hasil | Ya | Apa yang dikerjakan dan kondisi akhir unit |
| tanggal_kunjungan, pelaksana_id | Ya (lengkap) | Mitra yang berkunjung |
| konfirmasi_pic | Tutup | Nama, waktu, dan bukti konfirmasi di WhatsApp |
| berkas_pdf | Auto | Hasil cetak berkop EGZY (BA-03) |

### 1.6 Entitas pendukung

| Entitas | Atribut utama | Keterangan |
| --- | --- | --- |
| Klien | nama, wilayah, kontak PIC, nama grup WhatsApp | Contoh: Bapenda Provinsi Sumatera Barat. Pihak kontrak pilot perlu dipastikan |
| Lokasi | nama, alamat, kab/kota, provinsi, latitude, longitude | Koordinat dipakai peta hambatan (MP). Wajib lengkap sebelum go-live (NF-13) |
| Mitra | nama, wilayah (kab/kota), kontak penanggung jawab, status izin tertulis | Tidak login di MVP. Izin PIHAK PERTAMA perlu tercatat (PKS Pasal 4 ayat 2 huruf h) |
| Pengguna | nama, peran, status aktif | Peran: Admin, Helpdesk, Direktur, Teknisi/tim MDM. Tanpa akun bersama (NF-04) |
| Kategori | nama, subkategori, pihak_penanggung_jawab bawaan, perlakuan SLA | Perlakuan: berjalan, jeda dengan bukti, dinilai Direktur, atau tidak dihitung |
| Riwayat status | tiket_id, status_lama, status_baru, pengubah, waktu, alasan | Tidak boleh diubah atau dihapus |
| Lampiran | tiket_id, jenis (foto, screenshot, video), nama berkas, pengunggah, waktu | Tanpa data wajib pajak (NF-14) |
| Persetujuan | tiket_id, pemohon, keputusan, biaya, catatan, waktu | Hanya untuk tiket yang butuh biaya atau kunjungan. Tidak menghentikan SLA |
| Audit log | pengguna, aksi, entitas, nilai lama dan baru, waktu | Mencatat perubahan data penting (AU) |

## 2. Relasi dan aturan integritas

Relasi utama mengikuti BRD: satu klien punya banyak lokasi dan kontrak, satu lokasi banyak unit, satu unit banyak tiket. Satu tiket punya paling banyak satu berita acara, serta banyak riwayat status, jeda, lampiran, dan persetujuan.

1. **Tiket selalu menunjuk satu unit.** Klien, lokasi, kontrak, dan aturan SLA diturunkan dari unit, bukan diketik ulang.
2. **Kontrak aktif untuk satu unit ditentukan oleh klien dan tanggal laporan.** Jika tidak ada kontrak aktif, tiket tetap bisa dibuat tetapi `dihitung_sla` bernilai salah dan Direktur diberi tahu.
3. **Tiket tidak bisa dihapus**, hanya dibatalkan dengan alasan (AU-02, US-TK-07). Riwayat status dan audit log tidak bisa diubah.
4. **Satu penanggung jawab aktif per tiket.** Penggantian tercatat dengan waktu dan alasan (US-PN-01).
5. **Jeda SLA tidak boleh tumpang tindih** pada satu tiket. Jeda `pihak_ketiga` tanpa bukti ditolak sistem.
6. **Tiket tidak bisa ditutup** sebelum kategori, penyebab, pihak_penyebab, dan konfirmasi PIC terisi. Tiket tidak bisa berstatus Dikerjakan tanpa penanggung jawab.
7. **Berita acara tingkat lengkap wajib** jika jenis_penanganan = `kunjungan_mitra`. Untuk `remote_mdm` cukup catatan tindakan.
8. **Mitra dan kontrak tidak saling terikat di database.** Izin mitra dicatat sebagai atribut mitra, supaya kunjungan di wilayah tanpa izin tertulis bisa diberi peringatan (Saran).

## 3. Mesin status tiket

MVP memakai 8 status, dan perpindahan di luar 14 jalur ini ditolak sistem. Syarat dan pelaku tiap jalur tercantum di FRS (tabel aturan transisi status), jadi tidak diulang di sini.

*Diagram mesin status (8 status, 14 transisi) ada di dokumen aslinya. Jalur yang diizinkan:*

| Dari | Ke |
| --- | --- |
| Baru | Triase; Dibatalkan; Selesai – menunggu konfirmasi (khusus tiket cepat) |
| Triase | Menunggu persetujuan; Dikerjakan; Menunggu pihak ketiga; Dibatalkan |
| Menunggu persetujuan | Dikerjakan; Triase |
| Dikerjakan | Menunggu pihak ketiga; Selesai – menunggu konfirmasi |
| Menunggu pihak ketiga | Dikerjakan |
| Selesai – menunggu konfirmasi | Ditutup; Dikerjakan |

Status Dibuka kembali belum ada karena TT-03 berprioritas Should. Setiap perpindahan menyimpan pengubah, waktu, dan alasan di Riwayat status dan Audit log. Tabel berikut menyebut efek tiap status pada data:

| Status | Efek pada SLA | Field yang terisi saat masuk |
| --- | --- | --- |
| Baru | Berjalan sejak waktu_laporan | waktu_input |
| Triase | Berjalan. Respons awal tercapai di sini | waktu_respons_awal, kategori, prioritas |
| Menunggu persetujuan | Berjalan. Menunggu Direktur tidak menjeda SLA | Persetujuan (pemohon, estimasi biaya) |
| Dikerjakan | Berjalan | penanggung_jawab, jenis_penanganan |
| Menunggu pihak ketiga | **Berhenti**, wajib bukti | Jeda SLA (pihak_penyebab, keterangan, bukti) |
| Selesai – menunggu konfirmasi | **Berhenti** | waktu_selesai, Berita acara atau catatan tindakan |
| Ditutup | Selesai, status akhir | waktu_ditutup, pihak_penyebab, konfirmasi_pic |
| Dibatalkan | Tidak dihitung, status akhir | waktu_ditutup, alasan pembatalan |

## 4. Aturan SLA sebagai data

PKS Sumbar hanya mengikat satu angka: respons awal 2 jam kerja (Pasal 9 ayat 2). Karena itu sistem menyimpan dua penghitung dengan bobot berbeda: respons awal (target kontrak) dan waktu pemulihan (metrik pantau).

| Penghitung | Rumus | Target | Dasar |
| --- | --- | --- | --- |
| Respons awal | jam kerja antara waktu_laporan dan waktu_respons_awal. Tidak dijeda | Kontrak: respons_awal_jam_kerja (Sumbar: 2) | PKS Pasal 9 ayat 2 |
| Waktu pemulihan | jam kerja antara waktu_laporan dan waktu_selesai, dikurangi total durasi_jam_kerja semua Jeda SLA | Tidak diperjanjikan. Target internal opsional, tidak ditampilkan ke klien | PKS Pasal 1 ayat 10, Pasal 9 ayat 3–5 |
| Downtime yang diperhitungkan | Waktu pemulihan tiket dengan pihak_penyebab = `egzy`, dalam_masa_layanan = benar | Hanya dilaporkan, belum ada target atau denda | PKS Pasal 1 ayat 7–9 |

Aturan hitung:

1. **Titik awal** selalu waktu_laporan (waktu pesan WhatsApp diterima), dengan syarat WhatsApp telah disepakati tertulis sebagai media resmi.
2. **Jam kerja** diambil dari Kontrak.jadwal_jam_kerja dan hari_libur. Laporan di luar jam kerja mulai dihitung pada jam kerja berikutnya. Nilai jam kerja masih `[disepakati]`.
3. **Hanya dua status yang menjeda SLA:** Menunggu pihak ketiga (wajib bukti) dan Selesai – menunggu konfirmasi. Menunggu persetujuan Direktur dan keterlambatan mitra **tidak** menjeda.
4. **Respons awal tetap dihitung apa pun penyebab gangguannya.** Pengecualian Pasal 9 ayat 5 (listrik, jaringan, host bank, ERI, Jasa Raharja, force majeure) berlaku pada waktu pemulihan dan downtime, bukan pada respons awal. Ini **saran** BA dan perlu ditinjau legal.
5. **Tiket dibuka kembali** melanjutkan sisa waktu sebelumnya (usulan, perlu konfirmasi).
6. **Tiket tidak dihitung dalam laporan SLA kontrak** jika dihitung_sla bernilai salah: batal, di luar masa layanan, atau tanpa kontrak aktif. Tiket itu tetap tercatat.

**Contoh uji (ilustrasi, bukan jam kerja kontrak).** Misalkan jam kerja 08.00–16.00 Senin sampai Jumat. Laporan Jumat 15.30 dan balasan pertama Senin 09.00 menghasilkan 0,5 jam (Jumat) + 1 jam (Senin) = 1,5 jam kerja, sehingga memenuhi target 2 jam kerja.

## 5. Peran dan hak akses

Hanya tiga peran yang login di MVP. PIC klien, pimpinan Bapenda, dan mitra lapangan tidak punya akun. Teknisi/tim MDM dipegang helpdesk yang sama, dan satu orang boleh memegang beberapa peran. Matriks ini adalah **usulan**.

| Data | Admin | Helpdesk (juga Teknisi/tim MDM) | Direktur |
| --- | --- | --- | --- |
| Tiket | Baca | Buat, baca, ubah lewat mesin status, batalkan dengan alasan | Baca |
| waktu_laporan | Ubah dengan alasan, tercatat | Isi saat input, boleh mundur paling jauh `[x]` | Baca |
| Master data (klien, lokasi, unit, kategori, mitra, pengguna) | Buat dan ubah | Baca | Baca |
| Kontrak dan parameter SLA | Buat dan ubah, tercatat di audit | Baca | Baca dan menyetujui perubahan |
| Jeda SLA | Baca | Buat dan akhiri, bukti wajib | Baca |
| Berita acara dan lampiran | Baca | Buat dan unggah | Baca |
| Persetujuan | Baca | Ajukan | Putuskan (setuju atau tolak, catatan wajib bila tolak) |
| Dashboard dan laporan | Baca | Baca | Baca dan unduh PDF |
| Riwayat status dan Audit log | Baca | Baca riwayat tiket sendiri | Baca |

**Aturan umum:** tidak ada peran yang dapat mengubah atau menghapus Riwayat status dan Audit log. Tiket tidak dapat dihapus oleh siapa pun. Akun cadangan helpdesk memakai peran yang sama dan tercatat atas nama orangnya sendiri.

## 6. Batas data, audit, dan retensi

PKS melarang EGZY mengakses atau menyimpan data layanan milik PIHAK PERTAMA di luar kepentingan pekerjaan (Pasal 1 ayat 2, Pasal 4 ayat 2 huruf e–f, Pasal 8 ayat 7). Karena itu TMS dirancang menyimpan data operasional kiosk, bukan data wajib pajak.

| Aturan | Isi | Dasar |
| --- | --- | --- |
| Dilarang disimpan | NIK, nama wajib pajak, plat nomor, nominal pajak, dan data transaksi. Kolom deskripsi dan lampiran diberi peringatan agar tidak memuatnya | PKS Pasal 8 ayat 7, NF-14 |
| Boleh disimpan | Nama dan nomor kontak PIC, nomor seri unit, lokasi dan koordinat, status perangkat dari MDM (versi, heartbeat) | NF-06, UU No. 27/2022 tentang PDP |
| Data dari MDM | Hanya metadata perangkat. Tidak mengambil isi layar atau data aplikasi pajak | PKS Pasal 1 ayat 2 |
| Audit log | Aksi pada Tiket, Kontrak, parameter SLA, Jeda SLA, pengguna, dan hak akses. Tidak bisa diubah atau dihapus | AU-01, AU-02 |
| Retensi | Tiket, berita acara, dan audit disimpan selama masa kontrak ditambah `[x]` tahun. Pengembalian atau penghapusan data saat PKS berakhir mengikuti ketentuan | NF-08, PKS Pasal 4 ayat 2 huruf f |
| Cadangan | Backup harian otomatis ke lokasi terpisah | NF-07 |

Penerapan aturan privasi dan retensi perlu ditinjau legal atau pimpinan sebelum go-live.

## 7. Asumsi, pertanyaan untuk developer, dan persetujuan

**Asumsi:**

- Masa layanan 1 tahun dihitung sejak tanggal BAST. PKS Pasal 9 ayat 7 juga menyebut "mulai beroperasinya", jadi tanggal mulai perlu dikonfirmasi per klien.
- Status, kategori, dan jenis jeda disimpan sebagai daftar tetap yang dikelola Admin, bukan teks bebas.
- Zona waktu semua data adalah WIB (NF-09).
- Integrasi MDM (id_mdm, sumber `mdm_proaktif`) bersifat opsional dan belum dijamin. Skema harus tetap bekerja tanpanya.

**Pertanyaan untuk developer:**

- [ ] Penomoran tiket dan berita acara: format `[x]`, dan apakah nomor boleh memuat kode klien.
- [ ] Penyimpanan lampiran (disk server atau object storage) dan ukuran maksimal `[x]`.
- [ ] Cara menghitung jam kerja lintas hari libur dan perubahan jadwal di tengah tiket.
- [ ] Pembuktian bahwa Riwayat status dan Audit log tidak bisa diubah (misalnya tabel hanya-tambah).
- [ ] Apakah satu tiket boleh mencakup lebih dari satu unit pada kejadian yang sama (satu lokasi, banyak unit). Usulan MVP: satu tiket satu unit.

**Persetujuan**

| Peran | Nama | Tanda tangan | Tanggal |
| --- | --- | --- | --- |
| Disusun oleh (Business Analyst) | [nama] | | |
| Ditinjau oleh (Developer internal) | [nama] | | |
| Disetujui oleh (Direktur) | [nama] | | |
