# Project Charter – EGZY Ticket Management System (Kiosk Purna Jual)

6 Nov 2026 · Rizal Fauzi

EGZY membangun sistem tiket internal untuk keluhan kiosk purna-BAST. Sistem dikembangkan sendiri (custom build) oleh developer internal dengan bantuan agentic AI. Uji coba dilakukan di Kab. Kepulauan Mentawai dan Kota Sawahlunto (Sumatera Barat), sebelum diperluas ke klien Jawa Barat.

## Informasi dokumen

| Item | Keterangan |
| --- | --- |
| Versi | 0.3 – Draf untuk dibahas (pembaruan: kapasitas helpdesk, mitra, MDM, PKS Sumbar) |
| Proyek | EGZY Ticket Management System (keluhan kiosk purna-BAST) |
| Business Analyst / pemilik dokumen | [nama BA] |
| Sponsor dan pemberi persetujuan | Direktur PT EGZY Nusantara Solusi – [nama] |
| Pelaksana pengembangan | Developer internal EGZY – [nama] |
| Dokumen berikutnya | Stakeholder map dan RACI, proses as-is/to-be, BRD |

Penanda isi: **Fakta** = dari jawaban BA atau dokumen. **Asumsi** = perlu dikonfirmasi. **Saran** = rekomendasi penyusun.

## Latar belakang dan pernyataan masalah

Masalahnya bukan kecepatan penanganan. Penanganan keluhan selama ini berjalan baik dan tidak ada komplain soal lambat. Masalahnya adalah **penanganan tidak terdokumentasi, tidak terukur, dan bergantung pada satu orang**. Kondisi ini akan menyulitkan EGZY saat jumlah unit bertambah dan saat kontrak beralih ke skema berlangganan.

**Fakta**

- Unit kiosk yang sudah BAST tersebar di Jawa Barat dan Sumatera Barat (jumlah pasti lihat Pertanyaan Terbuka).
- Rata-rata sekitar 15 keluhan per periode.
- Keluhan berulang: MDM *un-enroll* dan KTP reader. MDM sudah dikembangkan menjadi lebih baik.
- Klien melapor hanya lewat WhatsApp. Status dikabarkan di grup WhatsApp.
- Helpdesk hanya 1 orang. Penanganan diputuskan helpdesk dan disetujui Direktur.
- Pencatatan berupa daftar di Google Keep. Tidak ada berita acara perbaikan.
- Kontrak: tahun pertama sudah termasuk MDM, M2M, dan managed service dalam harga. Setelah itu menjadi berlangganan.
- Gangguan di luar tanggung jawab EGZY yang sering terjadi: listrik dan host bank.

**Analisis (saran)**

- Saat klien memutuskan lanjut berlangganan, EGZY belum punya **bukti kinerja layanan** (jumlah tiket, SLA tercapai, berita acara). Ini risiko komersial terbesar.
- Gangguan listrik dan host bank belum dipisahkan dari kesalahan EGZY. Kalau terjadi sengketa SLA, posisi EGZY lemah.
- Data akar masalah (MDM, KTP reader) belum terkumpul, padahal bisa dipakai untuk perbaikan produk dan pengadaan berikutnya.

## Tujuan dan indikator keberhasilan

Setiap keluhan tercatat, terukur terhadap SLA di PKS, dan punya bukti penyelesaian. Semua itu tanpa menambah beban helpdesk yang hanya 1 orang.

| # | Tujuan | Indikator (usulan, belum disepakati) | Cara ukur |
| --- | --- | --- | --- |
| 1 | Semua keluhan tercatat | 100% keluhan WhatsApp punya nomor tiket | Jumlah tiket dibanding jumlah laporan WA (dicek sampel) |
| 2 | SLA terukur sesuai PKS | % tiket memenuhi SLA ≥ [target dari PKS] | Dihitung otomatis dari waktu tiket, di luar masa jeda pihak ketiga |
| 3 | Bukti penyelesaian | Setiap tiket selesai punya berita acara perbaikan digital | Tiket ditutup tanpa berita acara = 0 |
| 4 | Bahan perpanjangan langganan | Laporan bulanan per Bapenda terkirim paling lambat tanggal [x] | Arsip laporan bulanan |
| 5 | Data akar masalah | Setiap tiket punya kategori dan penyebab | Rekap kategori per bulan (MDM, KTP reader, dll.) |
| 6 | Beban helpdesk tidak bertambah | Input satu tiket ≤ [x] menit | Diukur saat UAT |

## Ruang lingkup

MVP hanya mencakup keluhan kiosk purna-BAST, dengan WhatsApp tetap sebagai kanal utama klien. Klien tidak dipaksa pindah ke aplikasi baru.

**Termasuk (in-scope)**

- Produk: Self Service Kiosk (P10 Max) yang sudah BAST.
- Klien: Bapenda. Pilot di Kab. Kepulauan Mentawai dan Kota Sawahlunto, lalu klien Jawa Barat.
- Data master: klien, lokasi, unit kiosk (nomor seri, tanggal BAST), kontrak dan SLA per klien, serta **status kontrak per unit** (masa *include* / berlangganan / berakhir).
- Pencatatan tiket oleh helpdesk dari laporan WhatsApp, dibuat secepat mungkin.
- Alur status tiket, termasuk status **Menunggu pihak ketiga** (listrik, host bank) yang menghentikan hitungan SLA.
- Kategori masalah, termasuk MDM *un-enroll*, KTP reader, dan **di luar tanggung jawab EGZY**.
- Persetujuan Direktur di dalam sistem.
- Template pesan status yang tinggal disalin helpdesk ke grup WhatsApp.
- Berita acara perbaikan digital (PDF).
- Dashboard dan laporan SLA bulanan per Bapenda.

**Tidak termasuk (out-of-scope MVP)**

- Android Cash Register (A10 Plus) dan Smart Android POS (Y10 Pro).
- Pengiriman otomatis ke grup WhatsApp (fase 2, setelah opsi API diverifikasi).
- Tiket otomatis dari MDM (fase 2).
- Aplikasi mobile khusus teknisi, stok sparepart, dan penagihan langganan.

## Kondisi saat ini (as-is)

Seluruh alur saat ini berjalan di WhatsApp dan Google Keep. Satu-satunya jejak yang tersisa adalah chat dan catatan pribadi helpdesk.

1. PIC atau operator klien melaporkan keluhan di grup WhatsApp.
2. Helpdesk menerima laporan dan mencatatnya di daftar Google Keep.
3. Helpdesk menentukan penanganan, lalu meminta persetujuan Direktur.
4. Masalah ditangani secara remote (misalnya lewat MDM) atau lewat kunjungan teknisi.
5. Status dikabarkan kembali di grup WhatsApp.
6. Keluhan dianggap selesai tanpa berita acara.

**Celah (gap) yang harus ditutup sistem:** tidak ada nomor tiket, tidak ada stempel waktu untuk menghitung SLA, tidak ada pemisahan gangguan pihak ketiga, tidak ada berita acara, dan tidak ada rekap per klien atau per kategori. Proses *to-be* akan dirinci di dokumen proses dan BRD.

## Stakeholder dan peran

Ada tujuh pihak yang terlibat. Hanya helpdesk dan Direktur yang memakai sistem sehari-hari, dan mitra lapangan tidak login di MVP. Klien tetap berinteraksi lewat WhatsApp.

| Pihak | Peran terhadap sistem | Kepentingan utama |
| --- | --- | --- |
| PIC / operator klien (Bapenda) | Pelapor lewat WhatsApp | Kiosk cepat normal, status jelas |
| Pimpinan Bapenda | Penerima laporan SLA bulanan | Bukti layanan sesuai PKS, dasar perpanjangan |
| Helpdesk EGZY (1 orang) | Pengguna utama: input, triase, perbaikan remote lewat MDM (sekitar 70% masalah), update status | Pencatatan cepat, tidak menambah kerja |
| Direktur EGZY | Sponsor dan pemberi persetujuan penanganan | Kontrol biaya, visibilitas kinerja |
| Mitra lapangan | Mengerjakan kunjungan. Hasil dikirim lewat WhatsApp, tidak login di MVP | Penugasan dan lingkup kunjungan jelas |
| Developer internal | Membangun dan memelihara sistem | Spesifikasi jelas, scope terkendali |
| Pihak ketiga (PLN, bank host, provider M2M) | Penyebab eksternal, tidak memakai sistem | Dicatat sebagai jeda SLA |

Pembagian tanggung jawab detail (RACI) akan disusun di dokumen berikutnya.

## Asumsi, batasan, dan ketergantungan

Batasan terbesar adalah satu orang helpdesk dan klien yang hanya memakai WhatsApp. Desain sistem harus tunduk pada dua hal ini.

**Asumsi** (perlu dikonfirmasi)

- Klien tidak akan diminta memakai portal atau aplikasi baru pada fase MVP.
- Setiap PKS memuat SLA dan lingkup managed service yang bisa diterjemahkan menjadi aturan sistem. Isinya bisa berbeda antar klien.
- Helpdesk menangani sekitar 70% masalah sendiri lewat MDM, dan kunjungan lapangan dikerjakan mitra.
- Developer internal tersedia [x] hari per minggu untuk proyek ini.
- Sistem di-hosting di server atau cloud milik EGZY.

**Batasan**

- Helpdesk 1 orang yang juga memperbaiki sendiri, sehingga input tiket harus singkat dan bisa dilakukan dari ponsel.
- Layanan helpdesk hanya di jam kerja.
- WhatsApp tetap menjadi kanal resmi klien.
- Anggaran minimal: memakai developer internal dan tools AI, tanpa lisensi software.

**Ketergantungan**

- PKS Bapenda Sumbar sudah diterima (draf contoh): SLA kontrak hanya respons awal 2 jam kerja. PKS Jawa Barat dan daerah lain perlu dicek apakah sama.
- Data unit terpasang beserta status kontraknya.
- Keputusan tentang integrasi WhatsApp: API resmi atau tetap salin-tempel manual (lihat Risiko).

## Risiko awal dan mitigasi

Risiko paling besar adalah sistem gagal dipakai, bukan gagal dibangun. Mitigasinya berpusat pada kemudahan input dan aturan SLA yang benar.

| Risiko | Dampak | Mitigasi (saran) |
| --- | --- | --- |
| Helpdesk tidak sempat menginput tiket | Data bolong, tujuan gagal | Form input cepat via ponsel, isian minimal, pilih unit dari daftar |
| Administrasi tiket lebih berat dari perbaikan remote yang singkat | Helpdesk kewalahan, tim tidak produktif | Jalur tiket cepat, berita acara dua tingkat, batas beban sebagai syarat go-live, ukur kondisi awal 2 minggu |
| Pengiriman otomatis ke grup WhatsApp tidak didukung API resmi, atau gateway tidak resmi membuat nomor diblokir | Notifikasi gagal, nomor helpdesk hilang | MVP pakai template pesan siap salin. Otomasi fase 2 setelah opsi API diverifikasi |
| SLA di sistem tidak sama dengan PKS | Sengketa, EGZY dianggap wanprestasi | SLA disimpan per kontrak klien dan dicocokkan pasal demi pasal sebelum go-live |
| Gangguan listrik atau host bank dihitung sebagai pelanggaran EGZY | Kinerja EGZY tampak buruk | Status jeda SLA dan kategori di luar tanggung jawab EGZY, wajib diisi penyebab dan bukti |
| Keterlambatan mitra dihitung sebagai pelanggaran SLA EGZY | Sengketa SLA | Perjanjian dengan mitra disesuaikan dengan SLA PKS, dan waktu respons mitra dicatat |
| Persetujuan Direktur untuk setiap tiket memperlambat penanganan | Antrean tiket | Persetujuan hanya untuk tiket yang butuh biaya atau kunjungan (perlu keputusan) |
| Helpdesk tunggal berhalangan | Layanan berhenti | Akun cadangan dan SOP singkat untuk pengganti |
| Developer terbagi dengan proyek lain | Jadwal mundur | Scope MVP dikunci, fitur fase 2 tidak masuk sebelum go-live |
| Data pribadi pelapor (UU No. 27/2022 tentang PDP) | Risiko hukum | Simpan data minimal (nama dan nomor PIC saja), hak akses per role; ditinjau legal |
| Mitra lapangan bekerja tanpa persetujuan tertulis PIHAK PERTAMA (PKS Sumbar Pasal 4 ayat 2 huruf h) | Dianggap wanprestasi, kunjungan dipersoalkan | Minta persetujuan tertulis atau adendum (Pasal 13) sebelum mitra beroperasi; ditinjau legal |
| WhatsApp dan jam kerja belum disepakati tertulis (PKS Pasal 9 ayat 2, Pasal 11): awal SLA respons 2 jam kerja bisa diperdebatkan | Sengketa SLA respons | Berita acara atau surat kesepakatan yang menetapkan grup WhatsApp sebagai media resmi dan jam kerja helpdesk |

## Timeline dan milestone

Usulan target: pilot berjalan dalam 9 minggu, dengan dua gerbang yang tidak boleh dilewati. BRD harus disetujui Direktur sebelum desain dimulai, dan berita acara UAT harus ditandatangani sebelum go-live.

*[Diagram usulan jadwal · 6 fase, 2 gerbang persetujuan ada di dokumen aslinya.]*

Durasi setiap fase adalah asumsi penyusun. Durasi ini akan disesuaikan setelah ketersediaan developer dan kelengkapan dokumen PKS dipastikan.

## Pertanyaan terbuka dan persetujuan

Delapan hal di bawah ini perlu dijawab sebelum BRD difinalkan.

- [ ] Total unit BAST: 65 unit (sudah termasuk 15 di Sumbar) atau 80 unit (65 Jabar + 15 Sumbar)?
- [ ] Rata-rata 15 keluhan itu per minggu atau per bulan?
- [ ] Persetujuan Direktur diperlukan untuk setiap tiket, atau hanya untuk yang butuh biaya atau kunjungan?
- [ ] Unggah PKS Jawa Barat dan dokumen pengadaan (garansi, M2M), serta pastikan pihak kontrak pilot Mentawai dan Sawahlunto (Bapenda Provinsi atau Pemkab/Pemkot).
- [ ] Status kontrak setiap unit: masih masa *include* atau sudah berlangganan?
- [ ] Klien Jawa Barat masuk tahap kedua setelah pilot?
- [ ] Nomor WhatsApp helpdesk: nomor bisnis resmi atau nomor pribadi?
- [ ] Ketersediaan developer internal: berapa hari per minggu?

| Peran | Nama | Tanda tangan | Tanggal |
| --- | --- | --- | --- |
| Disusun oleh (Business Analyst) | [nama] | | |
| Disetujui oleh (Direktur) | [nama] | | |
