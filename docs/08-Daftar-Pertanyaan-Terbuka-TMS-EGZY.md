# Daftar Pertanyaan Terbuka – TMS EGZY

12 Nov 2026 · Rizal Fauzi

## 1. Tujuan dan cara memakai

Daftar ini menghimpun semua hal yang belum pasti dari BRD, FRS, Project Charter, Model Data, Backlog, dan UAT. Setiap pertanyaan menyebut dokumen yang terdampak dan akibatnya bila belum dijawab. Kolom Jawaban diisi bersama tanggalnya saat ada kepastian, lalu dokumen terdampak diperbarui. ID pada daftar ini (K-, MT-, TK-, IN-) hanya penomoran pertanyaan dan berbeda dari ID kebutuhan di BRD.

**Prioritas.** Pertanyaan bertanda P1 menghambat pekerjaan developer atau go-live pilot. P2 memengaruhi isi dokumen tetapi tidak menghambat sprint awal. P3 bisa menunggu setelah pilot berjalan.

| Prioritas | Jumlah | Contoh |
| --- | --- | --- |
| P1 | 7 | Jam kerja, izin mitra, pihak kontrak pilot, API MDM, helpdesk cadangan, lingkungan staging, pemutus go-live |
| P2 | 7 | PKS daerah lain, WhatsApp, jumlah unit, frekuensi keluhan, dokumen pengadaan, MDM On-Premise, koordinat unit |
| P3 | 3 | MP-04, audiens peta, laporan evaluasi tahunan |

Pembagian prioritas di atas adalah saran BA, bukan fakta dari dokumen.

## 2. Pertanyaan untuk klien (Bapenda)

| No | Pertanyaan | Dokumen terdampak | Bila belum dijawab | P | Jawaban (tanggal) |
| --- | --- | --- | --- | --- | --- |
| K-01 | Apa definisi jam kerja yang disepakati (hari dan jam, hari libur daerah)? PKS Sumbar memakai istilah ini pada respons awal 2 jam kerja (Pasal 9 ayat 2) tetapi tidak mendefinisikannya. | BRD SLA-06, Model Data Bagian 4, UAT UAT-10 sampai UAT-19 | Perhitungan SLA memakai jam ilustrasi, hasil laporan SLA bisa dipersoalkan | P1 | |
| K-02 | Siapa pihak yang menandatangani kontrak pada pilot: Pemerintah Provinsi, atau Pemkab Kepulauan Mentawai dan Pemkot Sawahlunto masing-masing? | Charter, BRD cakupan, RACI | Penentuan klien, pelaku, dan pelaporan belum pasti | P1 | |
| K-03 | Apakah PKS Jawa Barat dan daerah lain sama dengan contoh PKS Sumbar, atau ada perbedaan pada SLA, masa layanan, dan penanggung jawab? Mohon salinan PKS masing-masing. | BRD, FRS, Model Data | Aturan SLA dan masa layanan dirancang dari satu contoh saja | P2 | |
| K-04 | Apakah WhatsApp disepakati secara tertulis sebagai media pelaporan resmi, dan apakah foto atau video dari WhatsApp diterima sebagai bukti? | BRD aturan 7, open questions | Waktu laporan dan bukti keluhan bisa tidak diakui | P2 | |
| K-05 | Apakah dokumen pengadaan (kontrak, SPK, spesifikasi) memuat garansi dan skema M2M yang memengaruhi penanggung jawab penyebab? | BRD kategori, Model Data Jeda SLA | Penentuan penanggung jawab penyebab bisa keliru | P2 | |

Jawaban atas K-01 sampai K-05 saat ini masih asumsi. Satu-satunya sumber fakta adalah contoh PKS Sumbar yang Anda unggah.

## 3. Pertanyaan untuk mitra lapangan

| No | Pertanyaan | Dokumen terdampak | Bila belum dijawab | P | Jawaban (tanggal) |
| --- | --- | --- | --- | --- | --- |
| MT-01 | Apakah klien sudah memberi persetujuan tertulis atas pelibatan mitra untuk kunjungan lapangan? PKS Sumbar melarang pengalihan pekerjaan kepada pihak lain tanpa persetujuan tertulis. | Charter risiko, BRD pertanyaan terbuka, RACI | Kunjungan mitra berisiko dianggap pelanggaran PKS, dan pilot terhambat | P1 | |

**Saran BA:** minta persetujuan tertulis klien sebelum mitra ditugaskan pada tiket pertama. Pembahasan klausul ini perlu ditinjau legal (lihat Bagian 6).

## 4. Pertanyaan teknis

| No | Pertanyaan | Dokumen terdampak | Bila belum dijawab | P | Jawaban (tanggal) |
| --- | --- | --- | --- | --- | --- |
| TK-01 | Apakah MDM menyediakan API (baca status perangkat, jalankan perintah remote), dan apa metode autentikasinya? Kredensial tidak ditulis di dokumen, cukup dicatat sebagai `[kredensial dikelola terpisah]`. | BRD kebutuhan integrasi, Model Data, Backlog IN-xx | Integrasi MDM tidak bisa dirancang, tiket tetap dicatat manual | P1 | |
| TK-02 | Karena MDM bersifat On-Premise (PKS Sumbar), dapatkah server TMS menjangkaunya (jaringan, VPN, izin dari klien)? | Charter risiko, BRD, FRS integrasi | Integrasi MDM bisa tidak mungkin tanpa izin jaringan klien | P2 | |
| TK-03 | Apakah koordinat (lintang dan bujur) tiap unit kiosk tersedia dan akurat? | Model Data entitas Unit, Backlog MP-xx, UAT UAT-35 sampai UAT-38 | Fitur peta tidak bisa dipakai atau harus diisi manual | P2 | |

Pertanyaan TK-01 dan TK-02 perlu dijawab pihak yang mengelola MDM. Bila MDM dikelola klien, jawabannya datang dari klien.

## 5. Pertanyaan internal EGZY

| No | Pertanyaan | Dokumen terdampak | Bila belum dijawab | P | Jawaban (tanggal) |
| --- | --- | --- | --- | --- | --- |
| IN-01 | Siapa petugas cadangan helpdesk yang bisa menggantikan saat petugas utama tidak ada? | BRD batas beban, UAT BEB-04, RACI | Sistem bergantung pada satu orang, uji orang kedua tidak bisa dijalankan | P1 | |
| IN-02 | Apakah lingkungan staging terpisah dari produksi sudah tersedia sebelum UAT? Tiket tidak bisa dihapus (AU-02), sehingga data uji tidak boleh masuk produksi. | Model Data Bagian 6, UAT Bagian 1 | UAT mengotori data produksi atau tertunda | P1 | |
| IN-03 | Siapa yang memutuskan Go atau No-Go, dan apakah klien perlu menerima hasil UAT? | UAT Bagian 4 dan 5, Charter | Keputusan go-live tidak punya pemilik | P1 | |
| IN-04 | Berapa total unit kiosk yang dilayani: 65 atau 80? | Charter, BRD cakupan, UAT data uji | Perkiraan beban dan cakupan data awal bisa meleset | P2 | |
| IN-05 | Apakah 15 keluhan itu per minggu atau per bulan? Ini menentukan batas beban helpdesk. | BRD batas beban, UAT Bagian 3 | Angka batas `[x]` tidak bisa ditetapkan | P2 | |
| IN-06 | Apakah MP-04 dinaikkan prioritasnya menjadi Must? Saat ini berstatus Should. | Backlog | Fitur tetap di luar MVP | P3 | |
| IN-07 | Siapa pembaca peta (MP-xx): helpdesk saja, atau juga klien dan mitra? Klien dan mitra tidak login. | BRD, FRS, Model Data peran | Bentuk dan hak akses peta belum jelas | P3 | |
| IN-08 | Format dan isi laporan evaluasi tahunan (RP-07) untuk klien: apa yang ingin dilihat, dan siapa yang menyusun? | BRD RP-07, FRS | RP-07 tetap tanpa user story | P3 | |

## 6. Peninjauan legal dan pimpinan

Hal berikut bukan pertanyaan ke pihak luar, tetapi keputusan atau tafsir yang sebaiknya ditinjau sebelum dokumen dipakai sebagai dasar kerja atau laporan ke klien. BA bukan konsultan hukum, jadi finalisasi ada pada legal dan pimpinan.

| No | Hal yang ditinjau | Peninjau |
| --- | --- | --- |
| R-01 | Aturan SLA: respons awal 2 jam kerja dihitung terlepas dari penyebab keterlambatan, sedangkan pemulihan hanya metrik dan bukan janji. Ini saran BA, bukan bunyi PKS. | Legal dan Direktur |
| R-02 | Penafsiran penanggung jawab penyebab dan akibatnya pada downtime yang diperhitungkan di PKS | Legal |
| R-03 | Pelibatan mitra lapangan terhadap larangan pengalihan pekerjaan tanpa persetujuan tertulis, serta bentuk surat persetujuannya | Legal dan Direktur |
| R-04 | Batas data: TMS tidak menyimpan data wajib pajak, MDM hanya metadata perangkat | Legal dan Developer |
| R-05 | Ambang go/no-go dan target penyelesaian internal sebelum dipakai sebagai komitmen | Direktur |

Setelah K-01 sampai TK-03 dijawab, dokumen yang terdampak (BRD, FRS, Model Data, Backlog, UAT) perlu diperbarui bersamaan agar angka dan istilahnya tetap sama.
