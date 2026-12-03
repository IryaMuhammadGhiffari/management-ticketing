# FRS – User Story dan Kriteria Penerimaan MVP – EGZY Ticket Management System

12 Nov 2026 · Rizal Fauzi

Dokumen ini menurunkan **36 kebutuhan wajib (Must)** di BRD v0.3 menjadi user story dan kriteria penerimaan yang bisa langsung dikerjakan developer dan diuji saat UAT. Kebutuhan Should dan Could belum dibuatkan story. Semuanya akan ditulis setelah pilot berjalan.

## Cara membaca dokumen

| Item | Keterangan |
| --- | --- |
| Versi | 0.1 – Draf untuk review |
| Dokumen acuan | BRD v0.3; Stakeholder, RACI, dan Proses To-Be v0.1; Project Charter v0.2 |
| Pemilik dokumen | Business Analyst – [nama] |
| Peninjau teknis | Developer internal – [nama] |
| Pemberi persetujuan | Direktur PT EGZY Nusantara Solusi – [nama] |

**Format story:** *Sebagai [peran], saya ingin [tindakan], agar [manfaat].* Setiap story diberi ID `US-` ditambah kode kebutuhan BRD, sehingga mudah dilacak (contoh: US-TK-01 berasal dari TK-01).

**Peran:** Admin, Helpdesk (yang juga memperbaiki remote), dan Direktur. PIC klien dan mitra lapangan **tidak login** di MVP. Keduanya berinteraksi lewat WhatsApp, dan helpdesk yang menginput hasilnya.

**Penanda:** `[x]` = angka belum final dan menunggu PKS atau keputusan. **(usulan)** = rekomendasi penyusun yang perlu dikonfirmasi.

**Definisi selesai (Definition of Done, usulan)** untuk setiap story:

1. Seluruh kriteria penerimaan lulus.
2. Aturan bisnis di story punya pengujian otomatis.
3. Setiap perubahan data tercatat di audit log (US-AU-01).
4. Tampilan diuji di layar ponsel.
5. Tidak ada kredensial atau data asli klien di kode atau data uji.
6. Kode direview manusia sebelum digabung.

**Catatan pengisian data awal:** unit kiosk yang sudah BAST dimasukkan developer lewat skrip impor satu kali dari Excel. Fitur impor di dalam aplikasi (MD-05) berprioritas Should.

## Epic 1 – Master data

Master data adalah fondasi: tanpa unit, lokasi, dan kontrak yang benar, SLA dan peta tidak bisa dihitung. Epic ini berisi 4 story.

**US-MD-01 · Kelola klien** (BRD MD-01)

Sebagai Admin atau Helpdesk, saya ingin mengelola data klien Bapenda, agar tiket dan laporan bisa dikelompokkan per klien.

- Data klien: nama, wilayah (kab/kota dan provinsi), kontak PIC (nama dan nomor), dan nama grup WhatsApp.
- Nama klien unik. Duplikat ditolak dengan pesan yang jelas.
- Klien yang sudah punya unit atau tiket tidak bisa dihapus, hanya dinonaktifkan.

**US-MD-02 · Kelola kontrak dan parameter SLA** (BRD MD-02)

Sebagai Admin, saya ingin mencatat kontrak setiap klien beserta parameter SLA-nya, agar hitungan SLA mengikuti PKS masing-masing klien.

- Data kontrak: klien, nomor PKS, tanggal mulai dan akhir masa *include*, status (masa *include* / berlangganan / berakhir), dan parameter SLA per prioritas P1–P4 (target respons awal sesuai PKS, dan target penyelesaian internal yang opsional).
- Satu klien boleh punya lebih dari satu kontrak (misalnya setelah perpanjangan), tetapi hanya satu kontrak yang aktif pada satu tanggal *(usulan)*.
- Parameter SLA **tidak punya nilai bawaan**. Kontrak tanpa parameter SLA tidak bisa dipakai membuat tiket, dan muncul peringatan agar Admin melengkapi sesuai PKS.
- Jam kerja, hari libur, dan basis hitungan diatur di US-SLA-06.

**US-MD-03 · Kelola lokasi kiosk** (BRD MD-03)

Sebagai Admin atau Helpdesk, saya ingin mengelola lokasi penempatan kiosk beserta koordinatnya, agar lokasi bisa tampil di peta hambatan.

- Data lokasi: klien, nama lokasi, alamat, kab/kota, provinsi, latitude, dan longitude.
- Koordinat divalidasi supaya berada di wilayah Indonesia dan diisi dengan format angka desimal *(usulan)*.
- Lokasi tanpa koordinat tetap bisa disimpan, tetapi ditandai *belum terpetakan* dan tidak tampil di peta.
- Lokasi yang sudah punya unit tidak bisa dihapus, hanya dinonaktifkan.

**US-MD-04 · Kelola unit kiosk** (BRD MD-04)

Sebagai Admin atau Helpdesk, saya ingin mengelola data unit kiosk, agar setiap tiket terikat ke satu unit dan satu kontrak.

- Data unit: nomor seri, tipe, lokasi, tanggal BAST, versi aplikasi, dan status kontrak unit (masa *include* / berlangganan / berakhir).
- Nomor seri unik, dan satu unit hanya berada di satu lokasi pada satu waktu.
- Status kontrak unit mengikuti kontrak aktif klien. Helpdesk boleh mengoreksinya dengan alasan, dan koreksi tercatat di audit log.
- Pemindahan unit ke lokasi lain menyimpan riwayat lokasi sebelumnya.
- Pencarian unit berdasarkan sebagian nomor seri atau nama lokasi menampilkan hasil dengan klien, lokasi, dan status kontrak. Pencarian ini dipakai oleh US-TK-01.

## Epic 2 – Pencatatan tiket dan tiket cepat

Epic ini paling menentukan beban helpdesk. Sekitar 70% masalah selesai lewat remote, jadi jalur tiket cepat harus lebih ringan daripada mencatat di Google Keep. Epic ini berisi 7 story.

**US-TK-01 · Membuat tiket penuh** (BRD TK-01)

Sebagai Helpdesk, saya ingin membuat tiket dari ponsel dengan isian minimal, agar laporan WhatsApp langsung tercatat.

- Isian wajib: unit, deskripsi, waktu laporan, dan nama PIC pelapor.
- Unit dicari lewat US-MD-04. Setelah dipilih, klien, lokasi, dan status kontrak unit tampil otomatis.
- Tiket tidak bisa disimpan tanpa unit, dan sistem menampilkan pesan wajib memilih unit.
- Tiket yang tersimpan berstatus *Baru*.
- Formulir bisa diisi dari layar ponsel tanpa menggulir ke samping.

**US-TK-02 · Nomor tiket otomatis** (BRD TK-02)

Sebagai Helpdesk, saya ingin setiap tiket mendapat nomor otomatis, agar mudah dirujuk saat berkomunikasi dengan klien dan mitra.

- Format usulan `TKT-YYMM-0001`, berurutan per bulan.
- Nomor unik dan tidak pernah dipakai ulang, termasuk untuk tiket yang dibatalkan.
- Nomor tidak berubah setelah tiket dibuat.

**US-TK-03 · Waktu laporan sesuai jam WhatsApp** (BRD TK-03)

Sebagai Helpdesk, saya ingin mengisi waktu laporan sesuai jam pesan WhatsApp diterima, agar SLA dihitung dari waktu klien melapor, bukan waktu tiket diinput.

- Waktu laporan terisi jam sekarang sebagai nilai awal dan bisa diubah.
- Waktu laporan tidak boleh di masa depan, dan batas mundur maksimal [x] hari.
- Setiap perubahan waktu laporan tercatat di audit log, lengkap dengan nilai sebelum dan sesudah.
- Contoh uji: pesan diterima 08.10 dan tiket diinput 09.00 dengan waktu laporan 08.10. SLA dihitung dari 08.10.

**US-TK-04 · Lampiran** (BRD TK-04)

Sebagai Helpdesk, saya ingin melampirkan foto, tangkapan layar, atau video pendek ke tiket, agar bukti masalah tersimpan bersama tiketnya.

- Format yang diterima: gambar dan video pendek, dengan ukuran maksimal [x] MB per berkas.
- Lampiran tampil di tiket dan hanya bisa dibuka pengguna yang berhak.
- Lampiran bisa ditambah kapan saja, tetapi tidak bisa dihapus setelah tiket berstatus *Selesai – menunggu konfirmasi* *(usulan)*.

**US-TK-07 · Membatalkan tiket** (BRD TK-07)

Sebagai Helpdesk, saya ingin membatalkan tiket duplikat atau salah lapor, agar data tetap bersih tanpa menghapus jejak.

- Pembatalan wajib disertai alasan.
- Tiket yang dibatalkan tidak masuk hitungan SLA dan laporan bulanan, tetapi tetap tersimpan dan bisa dilihat.
- Tiket berstatus *Ditutup* tidak bisa dibatalkan.
- Pembatalan tercatat di audit log (ini dasar US-AU-02).

**US-TC-01 · Tiket cepat untuk perbaikan remote** (BRD TC-01)

Sebagai Helpdesk, saya ingin menyelesaikan masalah remote dengan dua isian dan satu tombol, agar pencatatan tidak lebih lama dari perbaikannya.

- Layar tiket cepat hanya meminta unit dan jenis masalah (kategori dan subkategori). Waktu laporan terisi jam sekarang dan bisa diubah.
- Menekan tombol *Selesai* menampilkan pilihan tindakan satu ketukan (lihat US-TC-02), lalu tiket langsung berstatus *Selesai – menunggu konfirmasi*.
- Tiket tetap bernomor, tercatat di riwayat status dengan stempel waktu tiap perpindahan, dan masuk hitungan SLA.
- Bila ternyata butuh kunjungan atau persetujuan, tiket dinaikkan ke alur penuh tanpa mengisi ulang.
- Target waktu pengisian tiket cepat ≤ [x] menit, diukur saat pilot.

**US-TC-02 · Catatan tindakan remote** (BRD TC-02)

Sebagai Helpdesk, saya ingin mencatat tindakan remote dengan memilih dari daftar, agar ada bukti perbaikan tanpa mengetik berita acara penuh.

- Pilihan tindakan: restart, *re-enroll*, push aplikasi, dan lainnya.
- Catatan teks bersifat opsional, tetapi wajib bila memilih *lainnya*.
- Lampiran tangkapan layar MDM bersifat opsional.
- Catatan tersimpan bersama nama pembuat dan waktunya, serta tampil di tiket dan laporan bulanan.

## Epic 3 – Triase dan persetujuan

Triase menentukan jalur tiket: tanggung jawab EGZY atau pihak ketiga, perlu persetujuan atau tidak. Epic ini berisi 4 story. Penandaan penyebab pihak ketiga (BRD TR-03) digabung ke US-SLA-03.

**US-TR-01 · Menetapkan kategori dan prioritas** (BRD TR-01)

Sebagai Helpdesk, saya ingin menetapkan kategori, subkategori, dan prioritas tiket, agar penanganan dan SLA mengikuti jenis masalahnya.

- Kategori dan subkategori dipilih dari daftar master (daftar awal di BRD Bagian 5).
- Prioritas dipilih dari P1 sampai P4 sesuai definisi di BRD Bagian 6.
- Kategori otomatis menampilkan pihak penanggung jawab: EGZY, Bapenda, pihak ketiga, atau force majeure.
- Mengubah prioritas setelah ditetapkan wajib disertai alasan.
- Tiket berpindah dari *Baru* ke *Triase* hanya bila kategori dan prioritas terisi.

**US-TR-02 · Tanda status kontrak unit** (BRD TR-02)

Sebagai Helpdesk, saya ingin melihat tanda yang jelas bila kontrak unit sudah berakhir, agar tiket itu diteruskan ke Direktur dan tidak otomatis dihitung SLA.

- Status kontrak unit (masa *include*, berlangganan, atau berakhir) tampil di tiket sejak dibuat.
- Unit dengan masa layanan 1 tahun berakhir (PKS Pasal 9 ayat 7–9) diberi tanda mencolok dan tiketnya masuk daftar keputusan Direktur.
- Tiket dari unit dengan masa layanan berakhir tidak dihitung dalam SLA kontrak dan laporan SLA bulanan.
- Keputusan Direktur (dilayani berbayar atau ditolak) dicatat di tiket. Aturan tarif menunggu keputusan bisnis [x].

**US-AP-01 · Mengajukan persetujuan penanganan** (BRD AP-01)

Sebagai Helpdesk, saya ingin mengajukan persetujuan ke Direktur untuk penanganan yang berbiaya atau butuh kunjungan, agar keputusan tercatat di tiket.

- Pengajuan hanya untuk penanganan berbiaya atau kunjungan. Penanganan remote tanpa biaya tidak memerlukan persetujuan.
- Isian wajib: alasan dan estimasi biaya (angka, boleh nol untuk kunjungan tanpa biaya langsung).
- Tiket berstatus *Menunggu persetujuan*, dan hitungan SLA **tetap berjalan**.
- Pengajuan yang sama tidak bisa dibuat dua kali selama masih menunggu keputusan.

**US-AP-02 · Direktur menyetujui atau menolak** (BRD AP-02)

Sebagai Direktur, saya ingin menyetujui atau menolak pengajuan dari ponsel, agar penanganan tidak tertahan.

- Daftar pengajuan yang menunggu keputusan tampil di halaman utama Direktur, beserta ringkasan tiket dan estimasi biaya.
- Keputusan berupa setuju atau tolak, disertai catatan. Catatan wajib diisi bila menolak.
- Nama dan waktu keputusan tercatat dan tidak bisa diubah.
- Setelah disetujui, tiket kembali ke *Dikerjakan*. Setelah ditolak, tiket kembali ke *Triase* dengan catatan Direktur *(usulan)*.
- Batas biaya untuk keputusan langsung oleh helpdesk, tanpa persetujuan, menunggu keputusan Direktur [Rp x].

## Epic 4 – Penanganan remote dan mitra lapangan

Helpdesk menangani sendiri masalah remote, sedangkan kunjungan dikerjakan mitra yang tidak login ke sistem. Karena itu semua hasil kunjungan masuk lewat helpdesk. Epic ini berisi 5 story.

**US-PN-01 · Penugasan satu penanggung jawab** (BRD PN-01)

Sebagai Helpdesk, saya ingin menugaskan tiket ke satu penanggung jawab aktif, agar jelas siapa yang memegang tiket.

- Penanggung jawab adalah Helpdesk sendiri (untuk remote) atau satu mitra (untuk kunjungan).
- Tiket tidak bisa berstatus *Dikerjakan* tanpa penanggung jawab.
- Penggantian penanggung jawab tercatat dengan waktu dan alasan.

**US-PN-02 · Jenis penanganan** (BRD PN-02)

Sebagai Helpdesk, saya ingin mencatat apakah penanganan dilakukan remote atau kunjungan, agar laporan bisa menunjukkan proporsi keduanya.

- Jenis penanganan (remote via MDM atau kunjungan lapangan) wajib dipilih saat tiket masuk *Dikerjakan*.
- Jenis bisa diubah dari remote ke kunjungan tanpa mengisi ulang tiket.
- Perubahan jenis tercatat di riwayat tiket.

**US-PN-04 · Mencatat hasil kunjungan mitra** (BRD PN-04)

Sebagai Helpdesk, saya ingin mencatat hasil kunjungan dari laporan WhatsApp mitra, agar bukti kunjungan tersimpan di tiket.

- Isian: nama mitra, waktu tiba, waktu selesai, tindakan, dan foto sebelum dan sesudah.
- Waktu tiba tidak boleh lebih awal dari waktu penugasan, dan waktu selesai tidak boleh lebih awal dari waktu tiba.
- Data ini menjadi bahan berita acara kunjungan (US-BA-02) dan wajib terisi sebelum berita acara dibuat.

**US-MT-01 · Kelola data mitra** (BRD MT-01)

Sebagai Admin atau Helpdesk, saya ingin mengelola data mitra lapangan, agar penugasan kunjungan bisa diarahkan ke mitra yang tepat.

- Data mitra: nama, wilayah (kab/kota), dan kontak penanggung jawab.
- Satu wilayah boleh punya lebih dari satu mitra *(asumsi)*.
- Mitra yang pernah ditugaskan tidak bisa dihapus, hanya dinonaktifkan.

**US-MT-02 · Menugaskan mitra lewat template WhatsApp** (BRD MT-02)

Sebagai Helpdesk, saya ingin sistem menyiapkan pesan penugasan untuk mitra, agar saya tidak menulis ulang rincian tiket.

- Mitra dipilih dari daftar, dengan mitra di wilayah unit tampil paling atas.
- Sistem membuat teks pesan berisi nomor tiket, nomor seri unit, lokasi, kontak PIC klien, ringkasan masalah, dan ringkasan riwayat tiket unit.
- Teks siap disalin ke WhatsApp. Waktu penugasan tercatat saat helpdesk menandai pesan sudah dikirim.
- Keterlambatan mitra **tidak menghentikan** hitungan SLA EGZY.

## Epic 5 – SLA

Epic ini melindungi posisi EGZY sebagai pelaksana: SLA hanya berhenti pada kondisi yang bisa dibuktikan, dan angkanya selalu berasal dari PKS. Epic ini berisi 5 story. Semua angka dan definisi jam bergantung pada PKS pilot [pasal x].

**US-SLA-01 · Menghitung SLA respons awal dan waktu pemulihan** (BRD SLA-01)

Sebagai Direktur, saya ingin SLA setiap tiket dihitung otomatis sesuai kontrak dan prioritasnya, agar kinerja EGZY terukur tanpa hitung manual.

- Setiap tiket punya dua penghitung: waktu respons awal (target kontrak 2 jam kerja, PKS Pasal 9 ayat 2) dan waktu pemulihan (metrik pantau tanpa target kontrak, Pasal 9 ayat 3). Target penyelesaian internal bersifat opsional dan tidak ditampilkan ke klien.
- Hitungan mulai dari waktu laporan (US-TK-03), bukan waktu tiket diinput.
- Respons tercapai saat tiket pertama kali berpindah dari *Baru* ke *Triase* dan helpdesk menandai pesan status pertama sudah dikirim ke klien *(usulan)*. Untuk tiket cepat, respons tercapai saat tiket cepat dibuat.
- Penyelesaian tercapai saat tiket berstatus *Selesai – menunggu konfirmasi*.
- Hasil hitungan sama dengan hitungan manual dari data tiket (dasar uji laporan bulanan).

**US-SLA-02 · Jeda otomatis** (BRD SLA-02)

Sebagai Direktur, saya ingin hitungan SLA berhenti otomatis pada kondisi yang sah, agar EGZY tidak dihitung terlambat karena hal di luar kendalinya.

- Hitungan berhenti saat status *Menunggu pihak ketiga* dan *Selesai – menunggu konfirmasi*.
- Hitungan **tetap berjalan** saat status *Menunggu persetujuan*, saat menunggu mitra, dan pada status internal EGZY lainnya.
- Hitungan berlanjut saat tiket kembali ke *Dikerjakan*. Total durasi jeda tersimpan per tiket.
- Tiket yang kembali dari *Selesai – menunggu konfirmasi* ke *Dikerjakan* melanjutkan dari sisa waktu sebelumnya *(usulan, perlu dicocokkan dengan PKS)*.

**US-SLA-03 · Bukti jeda pihak ketiga** (BRD SLA-03, termasuk TR-03)

Sebagai Helpdesk, saya ingin menandai penyebab pihak ketiga dengan buktinya, agar jeda SLA bisa dipertanggungjawabkan kepada klien.

- Mengubah status ke *Menunggu pihak ketiga* mewajibkan pihak penyebab (listrik, host bank, atau lainnya), keterangan, dan minimal satu bukti (foto atau tangkapan layar).
- Tanpa ketiga isian itu, perubahan status ditolak dan SLA tetap berjalan.
- Jeda pihak ketiga tampil terpisah dari keterlambatan EGZY di tiket dan di laporan bulanan.
- Mitra bukan pihak ketiga. Waktu menunggu mitra tidak boleh dijadikan alasan jeda.

**US-SLA-04 · Indikator sisa waktu SLA** (BRD SLA-04)

Sebagai Helpdesk, saya ingin melihat sisa waktu SLA di daftar tiket, agar saya tahu tiket mana yang perlu ditangani lebih dulu.

- Tiap tiket menampilkan salah satu dari tiga kondisi: aman, mendekati, atau terlewat. Ambang *mendekati* adalah sisa waktu di bawah [x]%.
- Kondisi ditunjukkan dengan teks atau ikon, tidak hanya warna.
- Daftar bisa diurutkan menurut sisa waktu terpendek.
- Kondisi diperbarui saat daftar dimuat dan secara berkala setiap [x] menit.

**US-SLA-06 · Jam kerja, hari libur, dan zona waktu** (BRD SLA-06)

Sebagai Admin, saya ingin mengatur jam kerja dan hari libur per kontrak, agar hitungan SLA sesuai definisi di PKS dan jam layanan helpdesk.

- Per kontrak diatur: hari dan jam kerja [disepakati lewat berita acara atau adendum, karena PKS tidak mendefinisikan jam kerja], daftar hari libur, dan basis hitungan (jam kerja atau jam kalender).
- Semua waktu memakai zona WIB.
- Laporan di luar jam kerja mulai dihitung pada jam kerja berikutnya.
- Tidak ada nilai bawaan. Kontrak tanpa pengaturan ini tidak bisa dipakai membuat tiket.
- Contoh uji: laporan Jumat pukul [x] setelah jam kerja berakhir mulai dihitung pada hari kerja berikutnya pukul [jam mulai kerja].

## Epic 6 – Berita acara dan pesan status

Berita acara adalah bukti penyelesaian untuk klien, dan pesan status adalah cara EGZY tetap berkomunikasi lewat WhatsApp tanpa mengetik ulang. Epic ini berisi 4 story.

**US-BA-01 · Syarat tiket dinyatakan selesai** (BRD BA-01)

Sebagai Direktur, saya ingin tiket tidak bisa selesai tanpa bukti penanganan, agar setiap penyelesaian bisa dipertanggungjawabkan.

- Tiket yang ditangani lewat kunjungan mitra tidak bisa berstatus *Selesai – menunggu konfirmasi* sebelum berita acara kunjungan terisi.
- Tiket yang ditangani remote tidak bisa berstatus *Selesai – menunggu konfirmasi* sebelum catatan tindakan (US-TC-02) terisi.
- Bila syarat belum terpenuhi, perubahan status ditolak dan sistem membuka formulir yang dibutuhkan.

**US-BA-02 · Isi berita acara kunjungan** (BRD BA-02)

Sebagai Helpdesk, saya ingin berita acara terisi sebagian besar dari data tiket, agar saya hanya melengkapi yang belum ada.

- Isi mengikuti BRD Bagian 8.1: nomor berita acara, nomor tiket, klien, lokasi, unit, keluhan dan waktu laporan, penyebab dan kategori, tindakan, jenis penanganan, waktu mulai dan selesai, durasi jeda pihak ketiga, foto sebelum dan sesudah, serta nama pelaksana dan PIC klien.
- Data yang sudah ada di tiket dan di hasil kunjungan (US-PN-04) terisi otomatis.
- Konfirmasi PIC dicatat sebagai nama PIC dan bukti, berupa foto tanda tangan atau tangkapan layar konfirmasi WhatsApp.

**US-BA-03 · PDF berita acara** (BRD BA-03)

Sebagai Helpdesk, saya ingin menghasilkan berita acara dalam PDF, agar bisa dikirim ke klien dan diarsipkan.

- PDF memakai kop dan format EGZY [template akan diberikan] dan nomor otomatis, format usulan `BA-YYMM-0001`.
- PDF bisa diunduh dan dibagikan lewat WhatsApp dari ponsel.
- Berita acara yang sudah final tidak bisa diubah. Koreksi dibuat sebagai revisi dengan nomor revisi, dan versi sebelumnya tetap tersimpan.

**US-NT-01 · Template pesan status** (BRD NT-01)

Sebagai Helpdesk, saya ingin sistem menyiapkan teks pesan setiap status berubah, agar saya tinggal menyalinnya ke grup WhatsApp klien.

- Setiap perubahan status menghasilkan teks pesan berbahasa Indonesia yang singkat dan sopan, berisi nomor tiket, unit, lokasi, status, dan langkah berikutnya.
- Teks ditampilkan siap disalin. Tombol salin dan tombol buka WhatsApp khusus ada di NT-02 (Should).
- Pesan tidak memuat data pribadi di luar nama PIC.
- Helpdesk menandai pesan sudah dikirim. Waktu tanda ini dipakai untuk menentukan respons pertama (US-SLA-01).

## Epic 7 – Penutupan, dashboard, laporan, dan audit

Epic ini menghasilkan nilai yang dilihat Direktur dan klien: tiket tertutup rapi, dashboard untuk memantau, dan laporan bulanan sebagai bukti kinerja saat perpanjangan langganan. Epic ini berisi 5 story. Pembukaan kembali tiket (TT-03) berprioritas Should, jadi di MVP masalah yang muncul lagi dicatat sebagai tiket baru yang menautkan tiket lama.

**US-TT-01 · Menutup tiket** (BRD TT-01)

Sebagai Helpdesk, saya ingin menutup tiket setelah PIC mengonfirmasi, agar penutupan didasari konfirmasi klien.

- Konfirmasi dicatat helpdesk: nama PIC, cara konfirmasi (WhatsApp atau lainnya), dan waktunya.
- Kategori, penyebab, dan pihak penanggung jawab penyebab (EGZY / Bapenda / pihak ketiga / force majeure) wajib terisi sebelum tiket ditutup, sebagai bahan rekap akar masalah dan dasar downtime yang diperhitungkan (PKS Pasal 1 ayat 9).
- Tiket yang sudah ditutup tidak bisa diubah. Masalah yang sama yang muncul lagi dicatat sebagai tiket baru yang menautkan tiket lama.
- Penutupan otomatis setelah [x] hari tanpa respons PIC ada di TT-02 (Should).

**US-RP-01 · Dashboard tiket** (BRD RP-01)

Sebagai Direktur atau Helpdesk, saya ingin melihat ringkasan tiket dalam satu layar, agar saya tahu kondisi layanan tanpa membuka tiket satu per satu.

- Menampilkan jumlah tiket terbuka per status dan per klien.
- Menampilkan daftar tiket yang mendekati atau melewati SLA.
- Bisa difilter per klien dan dibuka dari layar ponsel.
- Angka di dashboard sama dengan hitungan dari daftar tiket pada filter yang sama.

**US-RP-02 · Laporan SLA bulanan per Bapenda** (BRD RP-02)

Sebagai Direktur, saya ingin menghasilkan laporan SLA bulanan untuk setiap Bapenda, agar EGZY punya bukti layanan saat klien memutuskan lanjut berlangganan.

- Isi mengikuti BRD Bagian 8.2: jumlah tiket masuk, selesai, dan terbuka; persentase SLA respons dan penyelesaian per prioritas; rata-rata waktu respons dan penyelesaian; rekap per kategori dan unit paling bermasalah; daftar gangguan pihak ketiga beserta durasi dan buktinya; lampiran daftar tiket dan nomor berita acara; serta lembar pengesahan.
- Periode adalah bulan kalender, dan laporan bulan-bulan lalu bisa dibuat ulang.
- Hanya tiket dari kontrak yang aktif yang masuk SLA kontrak. Tiket batal dan tiket unit berkontrak berakhir tidak dihitung.
- Jeda pihak ketiga tampil terpisah dari keterlambatan EGZY.
- Persentase SLA di laporan sama dengan hitungan manual dari data tiket. Ini wajib lulus uji UAT.
- Keluaran berupa PDF dengan kop EGZY [template akan diberikan].

**US-AU-01 · Audit log** (BRD AU-01)

Sebagai Direktur, saya ingin semua perubahan data tercatat, agar ada jejak yang tidak bisa dibantah bila terjadi sengketa.

- Setiap perubahan pada tiket, kontrak, dan master data mencatat: siapa, kapan, nilai sebelum, dan nilai sesudah.
- Audit log tidak bisa diubah atau dihapus dari dalam aplikasi.
- Audit log bisa dilihat per tiket dan difilter per pengguna dan periode.
- Hanya Admin dan Direktur yang bisa membuka audit log.

**US-AU-02 · Tiket tidak bisa dihapus** (BRD AU-02)

Sebagai Direktur, saya ingin tiket tidak pernah bisa dihapus, agar tidak ada keluhan yang hilang tanpa jejak.

- Tidak ada tombol atau fungsi hapus tiket di aplikasi untuk peran mana pun.
- Tiket yang keliru hanya bisa dibatalkan lewat US-TK-07, dan tetap tersimpan.
- Percobaan penghapusan lewat antarmuka data atau perintah administrasi ditolak dan tercatat.

## Epic 8 – Peta hambatan

Epic ini mewujudkan permintaan pemantauan hambatan di lapangan. Di MVP, peta dan filter jenis hambatan wajib ada. Tabel peringkat yang bisa diurutkan (MP-04), tren (MP-05), dan sebaran (MP-06) berprioritas Should. Bila Direktur ingin pengurutan jenis hambatan sejak pilot, MP-04 perlu dinaikkan ke Must. Epic ini berisi 2 story.

**US-MP-01 · Peta lokasi kiosk berdasarkan kondisi** (BRD MP-01)

Sebagai Direktur atau Helpdesk, saya ingin melihat semua lokasi kiosk di peta dengan penanda kondisi, agar saya tahu di mana hambatan sedang terjadi.

- Setiap lokasi berkoordinat tampil sebagai satu penanda. Kondisinya ada tiga: normal (tanpa tiket terbuka), ada tiket terbuka, dan ada tiket yang melewati SLA.
- Kondisi dibedakan dengan warna **dan** ikon atau label, tidak hanya warna.
- Lokasi tanpa koordinat tidak tampil di peta, tetapi jumlahnya ditampilkan agar kekurangan data terlihat.
- Peta bisa dipakai dari layar ponsel. Peta dasar dipilih pada desain teknis (NF-13).
- Kondisi penanda sesuai data tiket terbaru saat peta dimuat.

**US-MP-02 · Filter jenis hambatan dan faktor lainnya** (BRD MP-02)

Sebagai Direktur atau Helpdesk, saya ingin menyaring peta berdasarkan jenis hambatan, agar saya bisa melihat sebaran satu jenis masalah, misalnya KTP reader.

- Filter tersedia untuk: kategori dan subkategori hambatan, klien, provinsi dan kab/kota, prioritas, status, dan periode.
- Beberapa filter bisa dipakai bersamaan. Filter yang aktif terlihat jelas dan bisa dihapus satu per satu atau sekaligus.
- Filter yang sama berlaku untuk peta dan rekap jumlah di sampingnya, sehingga keduanya selalu konsisten.
- Contoh uji: ada tiket terbuka kategori KTP reader di 2 lokasi dan kategori MDM di 1 lokasi. Setelah difilter kategori KTP reader, hanya 2 penanda yang tampil dan ringkasan tiketnya sesuai.

## Aturan transisi status tiket

MVP memakai delapan status, dan perpindahan di luar tabel ini harus ditolak sistem. Status *Dibuka kembali* belum termasuk karena TT-03 berprioritas Should. Setiap perpindahan menyimpan siapa, kapan, dan alasannya di riwayat status dan audit log.

| Dari | Ke | Oleh | Syarat |
| --- | --- | --- | --- |
| Baru | Triase | Helpdesk | Kategori dan prioritas terisi (US-TR-01) |
| Baru | Dibatalkan | Helpdesk | Alasan wajib (US-TK-07) |
| Baru | Selesai – menunggu konfirmasi | Helpdesk | Hanya lewat tiket cepat: unit, jenis masalah, dan tindakan terisi (US-TC-01, US-TC-02) |
| Triase | Menunggu persetujuan | Helpdesk | Alasan dan estimasi biaya (US-AP-01) |
| Triase | Dikerjakan | Helpdesk | Penanggung jawab dan jenis penanganan terisi (US-PN-01, US-PN-02) |
| Triase | Menunggu pihak ketiga | Helpdesk | Pihak penyebab, keterangan, dan minimal satu bukti (US-SLA-03) |
| Triase | Dibatalkan | Helpdesk | Alasan wajib |
| Menunggu persetujuan | Dikerjakan | Direktur | Setuju (US-AP-02) |
| Menunggu persetujuan | Triase | Direktur | Tolak, catatan wajib (US-AP-02) |
| Dikerjakan | Menunggu pihak ketiga | Helpdesk | Pihak penyebab, keterangan, dan minimal satu bukti (US-SLA-03) |
| Menunggu pihak ketiga | Dikerjakan | Helpdesk | Gangguan pulih. Hitungan SLA berlanjut (US-SLA-02) |
| Dikerjakan | Selesai – menunggu konfirmasi | Helpdesk | Catatan tindakan (remote) atau berita acara kunjungan (US-BA-01) terisi |
| Selesai – menunggu konfirmasi | Ditutup | Helpdesk | Konfirmasi PIC tercatat, kategori dan penyebab terisi (US-TT-01) |
| Selesai – menunggu konfirmasi | Dikerjakan | Helpdesk | PIC melaporkan belum selesai. Hitungan SLA melanjutkan sisa waktu *(usulan)* |

Status akhir adalah *Ditutup* dan *Dibatalkan*. Keduanya tidak bisa diubah kecuali lewat fitur yang disebut di BRD (pembukaan kembali, TT-03, Should).

Pada tiket cepat, sistem tetap mencatat riwayat status lengkap dengan stempel waktu yang sama, supaya laporan dan audit tidak berbeda dengan tiket biasa.

## Ketertelusuran, keputusan yang menunggu, dan persetujuan

Semua 36 kebutuhan Must di BRD v0.3 sudah punya story, dan tidak ada story tanpa kebutuhan BRD. Tabel ini dipakai untuk memeriksa kelengkapan sebelum developer mulai.

| Epic | Story | Kebutuhan BRD (Must) |
| --- | --- | --- |
| 1. Master data | 4 | MD-01, MD-02, MD-03, MD-04 |
| 2. Pencatatan tiket dan tiket cepat | 7 | TK-01, TK-02, TK-03, TK-04, TK-07, TC-01, TC-02 |
| 3. Triase dan persetujuan | 4 | TR-01, TR-02, AP-01, AP-02 (TR-03 digabung ke SLA-03) |
| 4. Penanganan remote dan mitra | 5 | PN-01, PN-02, PN-04, MT-01, MT-02 |
| 5. SLA | 5 | SLA-01, SLA-02, SLA-03, SLA-04, SLA-06 |
| 6. Berita acara dan pesan status | 4 | BA-01, BA-02, BA-03, NT-01 |
| 7. Penutupan, dashboard, laporan, audit | 5 | TT-01, RP-01, RP-02, AU-01, AU-02 |
| 8. Peta hambatan | 2 | MP-01, MP-02 |

**Keputusan dan data yang menunggu sebelum developer bisa menyelesaikan story:**

- [ ] Jam kerja yang disepakati (PKS Sumbar tidak mendefinisikannya), hari libur, dan apakah PKS Jawa Barat dan daerah lain sama dengan PKS Sumbar (US-MD-02, US-SLA-01, US-SLA-06).
- [ ] Konfirmasi dua usulan SLA: respons tercapai saat pesan status pertama ditandai terkirim, dan tiket yang kembali dari *Selesai – menunggu konfirmasi* melanjutkan sisa waktu (US-SLA-01, US-SLA-02).
- [ ] Angka yang masih `[x]`: ukuran maksimal lampiran, batas mundur waktu laporan, ambang *mendekati* SLA, interval pembaruan, batas biaya keputusan langsung helpdesk, dan target menit tiket cepat.
- [ ] Tarif dan aturan untuk unit dengan kontrak berakhir (US-TR-02).
- [ ] Template kop EGZY untuk berita acara dan laporan bulanan (US-BA-03, US-RP-02).
- [ ] Izin tertulis PIHAK PERTAMA untuk mitra lapangan (PKS Pasal 4 ayat 2 huruf h) dan kesepakatan tertulis bahwa WhatsApp adalah media laporan resmi (Pasal 9 ayat 2, Pasal 11).
- [ ] Pilihan peta dasar dan ketersediaan koordinat lokasi kiosk (US-MD-03, US-MP-01).
- [ ] Apakah tabel peringkat hambatan yang bisa diurutkan (MP-04) dinaikkan ke Must (Epic 8).
- [ ] Jawaban teknis MDM (API, GPS, status periferal, interval *heartbeat*, log tindakan) untuk story integrasi, yang belum ditulis karena masih bersyarat.

**Persetujuan**

| Peran | Nama | Tanda tangan | Tanggal |
| --- | --- | --- | --- |
| Disusun oleh (Business Analyst) | [nama] | | |
| Ditinjau oleh (Developer internal) | [nama] | | |
| Disetujui oleh (Direktur) | [nama] | | |
