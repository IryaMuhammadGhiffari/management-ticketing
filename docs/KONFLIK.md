# Konflik Dokumen – TMS EGZY

Dokumen sumber **tidak diubah**. File ini hanya mencatat pertentangan antar dokumen dan
keputusan implementasi berdasarkan urutan otoritas yang ditetapkan:

**03 BRD → 04 Model Data/Status/SLA/Hak Akses → 05 FRS → 06 Backlog → 07 UAT**

Catatan: `02 Stakeholder/RACI/To-Be` tidak masuk urutan otoritas, sehingga dipakai sebagai
konteks proses, bukan penentu aturan teknis.

| ID | Konflik | Sumber | Keputusan implementasi | Status |
| --- | --- | --- | --- | --- |
| K-01 | Versi acuan basi: dok 03 menyebut Charter v0.1, dok 05 menyebut BRD v0.3 & Charter v0.2 | 03, 05 | Pakai isi terbaru: BRD v0.4 dan Model Data 12 Nov 2026. Metadata versi di dokumen lama diabaikan | Selesai |
| K-02 | "Delapan status": dok 02 memasukkan *Dibuka kembali* + *Dibatalkan* (9), dok 04 memasukkan *Dibatalkan* tanpa *Dibuka kembali* | 02, 04, 05 | Pakai 8 status dok 04: Baru, Triase, Menunggu persetujuan, Dikerjakan, Menunggu pihak ketiga, Selesai – menunggu konfirmasi, Ditutup, Dibatalkan. *Dibuka kembali* tidak ada di MVP (TT-03 Should) | Selesai |
| K-03 | Reopen: dok 02 memakai nomor tiket yang sama; FRS MVP membuat tiket baru yang menautkan tiket lama; model data tidak punya field tautan | 02, 04, 05 | MVP tidak punya status/aksi reopen. Tiket baru menyimpan `parent_ticket_id` (nullable) agar US-TT-01 Must tetap terpenuhi | Selesai |
| K-04 | SLA per prioritas diminta BRD MD-02 dan FRS US-MD-02, tetapi entitas Kontrak hanya punya satu `respons_awal_jam_kerja` | 03, 04, 05 | Tambah tabel `contract_sla_targets` (kontrak × prioritas) berisi target respons dan target penyelesaian internal opsional. Nilai tetap data, bukan hardcode | Selesai |
| K-05 | Respons awal butuh penanda "pesan status terkirim", tetapi tidak ada field penyimpanannya | 04, 05 | Tambah `waktu_pesan_status_terkirim` (nullable) pada tiket. `waktu_respons_awal` diisi saat transisi ke Triase **dan** penanda terkirim ada. Definisi ini masih usulan FRS → lihat `KEPUTUSAN.md` Q-SLA-01 | Perlu konfirmasi |
| K-06 | FRS mewajibkan riwayat pemindahan lokasi unit, model data tidak punya entitasnya | 04, 05 | Tambah tabel `unit_location_histories` (unit, lokasi lama, lokasi baru, waktu, pengubah) | Selesai |
| K-07 | Hak akses bentrok: BRD §3 memberi Direktur "triase dan menugaskan" dan Teknisi "isi berita acara"; dok 04 §5 hanya tiga peran login dan berita acara oleh Helpdesk | 03, 04 | Ikuti dok 04: Direktur baca tiket, tidak triase; berita acara dibuat Helpdesk. Teknisi/tim MDM dipegang Helpdesk | Selesai |
| K-08 | UAT menguji fitur Should sebagai Must: klik penanda menampilkan ringkasan (MP-03), AC-6 reopen (TT-03), dan menyebut "38 skenario Must" | 03, 05, 06, 07 | Hanya 36 Must yang dibangun dan diuji. MP-03 dan AC-6 tidak masuk UAT MVP | Selesai |
| K-09 | ID pertanyaan di dok 08 bertabrakan dengan ID kebutuhan BRD (`TK-01`, `MT-01`, `IN-01`) | 03, 08 | Pertanyaan diberi prefix `Q-` di `KEPUTUSAN.md` | Selesai |
| K-10 | BRD menyebut 4 peran login (termasuk Teknisi), dok 04 menyebut 3 peran login | 03, 04 | Pakai 3 peran: Admin, Helpdesk (merangkap Teknisi/tim MDM), Direktur | Selesai |
| K-11 | `status_layanan` unit: dok 04 menyebut Auto, FRS US-MD-04 membolehkan Helpdesk mengoreksi | 04, 05 | Nilai utama dihitung otomatis dari tanggal. Koreksi manual hanya oleh Admin, wajib alasan, tercatat audit | Selesai |
| K-12 | TR-03 berisi "Digabung ke SLA-03" pada kolom prioritas, bukan nilai MoSCoW | 03 | TR-03 tidak dihitung sebagai kebutuhan terpisah; perilakunya ada di SLA-03 | Selesai |
| K-13 | FRS menyebut "36 Must di BRD v0.3", sedangkan BRD terbaru v0.4 | 03, 05 | Jumlah Must tetap 36 dan sudah diverifikasi; acuan isi memakai v0.4 | Selesai |
| K-14 | BRD AC-6 (reopen) dan sebagian AC-8 (ringkasan penanda) berstatus Should tetapi muncul di daftar AC | 03, 07 | AC yang bergantung pada fitur Should tidak diuji di MVP | Selesai |

## Dampak ke kode

- Enum status dan tabel transisi mengikuti K-02.
- `TicketStatusService` menjadi satu-satunya pintu transisi (14 jalur).
- Migrasi tambahan: `contract_sla_targets`, `unit_location_histories`, `parent_ticket_id`,
  `waktu_pesan_status_terkirim`.
- Policy per peran mengikuti dok 04 §5 (K-07).
- UAT MVP hanya mencakup 36 Must (K-08).
