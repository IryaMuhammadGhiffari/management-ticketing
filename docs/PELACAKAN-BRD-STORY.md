# Pelacakan BRD → Story → Status

Dokumen ini adalah tabel pelacakan yang diminta `AGENTS.md`. Isinya hanya 36 kebutuhan
**Must**; kebutuhan Should/Could tidak dibangun di MVP.

Legenda status: `selesai` = tes hijau dan dapat dipakai; `belum` = belum dikerjakan;
`sebagian` = struktur data/tes ada, antarmuka menyusul.

## Sprint 1 – Fondasi dan master data (8 story)

| Kebutuhan BRD | Story (FRS) | Hasil | Status |
| --- | --- | --- | --- |
| MD-01 | US-MD-01 Kelola klien | Model `Client`, policy, resource Filament, tes unik & larangan hapus | selesai |
| MD-02 | US-MD-02 Kelola kontrak dan parameter SLA | `Contract` + `contract_sla_targets` per prioritas, tanpa nilai bawaan, resource + relation manager | selesai |
| MD-03 | US-MD-03 Kelola lokasi kiosk | `Location`, koordinat opsional, penanda belum terpetakan, larangan hapus berunit | selesai |
| MD-04 | US-MD-04 Kelola unit kiosk | `Unit`, nomor seri unik, status layanan otomatis, riwayat pindah lokasi, pencarian | selesai |
| MT-01 | US-MT-01 Kelola data mitra | `Partner`, banyak mitra per wilayah, syarat izin tertulis | selesai |
| SLA-06 | US-SLA-06 Jam kerja, hari libur, zona waktu | `contract_work_hours`, `contract_holidays`, `WorkHourCalculator`, `SlaClock`, WIB | selesai |
| AU-01 | US-AU-01 Audit log | spatie/activitylog pada master data, model `Activity` menolak ubah/hapus | selesai |
| AU-02 | US-AU-02 Tiket tidak bisa dihapus | `Ticket` menolak `delete()` untuk semua peran, policy delete = false | selesai |

## Sprint 2 – Tiket inti dan tiket cepat (10 story)

| Kebutuhan BRD | Story (FRS) | Status |
| --- | --- | --- |
| TK-01 | US-TK-01 Membuat tiket penuh | `TicketService`, skema wajib unit/deskripsi/waktu laporan/PIC pelapor, status `Baru`, audit create | selesai |
| TK-02 | US-TK-02 Nomor tiket otomatis | `TicketService::generateNomorTiket`, format `TKT-YYMM-0001`, berurutan per bulan, tidak pernah reuse | selesai |
| TK-03 | US-TK-03 Waktu laporan sesuai jam WhatsApp | belum |
| TK-04 | US-TK-04 Lampiran | belum |
| TK-07 | US-TK-07 Membatalkan tiket | belum |
| TC-01 | US-TC-01 Tiket cepat untuk perbaikan remote | belum |
| TC-02 | US-TC-02 Catatan tindakan remote | belum |
| TR-01 | US-TR-01 Menetapkan kategori dan prioritas | belum |
| TR-02 | US-TR-02 Tanda status kontrak unit | belum |
| SLA-01 | US-SLA-01 Menghitung SLA respons awal dan waktu pemulihan | belum |

## Sprint 3 – Penanganan, persetujuan, dan jeda SLA (10 story)

| Kebutuhan BRD | Story (FRS) | Status |
| --- | --- | --- |
| PN-01 | US-PN-01 Penugasan satu penanggung jawab | belum |
| PN-02 | US-PN-02 Jenis penanganan | belum |
| PN-04 | US-PN-04 Mencatat hasil kunjungan mitra | belum |
| NT-01 | US-NT-01 Template pesan status | belum |
| MT-02 | US-MT-02 Menugaskan mitra lewat template WhatsApp | belum |
| AP-01 | US-AP-01 Mengajukan persetujuan penanganan | belum |
| AP-02 | US-AP-02 Direktur menyetujui atau menolak | belum |
| SLA-02 | US-SLA-02 Jeda otomatis | belum |
| SLA-03 | US-SLA-03 Bukti jeda pihak ketiga | belum |
| SLA-04 | US-SLA-04 Indikator sisa waktu SLA | belum |

## Sprint 4 – Berita acara, penutupan, laporan, dan peta (8 story)

| Kebutuhan BRD | Story (FRS) | Status |
| --- | --- | --- |
| BA-01 | US-BA-01 Syarat tiket dinyatakan selesai | belum |
| BA-02 | US-BA-02 Isi berita acara kunjungan | belum |
| BA-03 | US-BA-03 PDF berita acara | belum |
| TT-01 | US-TT-01 Menutup tiket | belum |
| RP-01 | US-RP-01 Dashboard tiket | sebagian (ringkasan status dan daftar tiket terbuka; indikator SLA mendekati/melewati belum) |
| RP-02 | US-RP-02 Laporan SLA bulanan per Bapenda | belum |
| MP-01 | US-MP-01 Peta lokasi kiosk berdasarkan kondisi | belum |
| MP-02 | US-MP-02 Filter jenis hambatan dan faktor lainnya | belum |

## Catatan

- Total = 8 + 10 + 10 + 8 = **36 Must**.
- US-AU-02 dijadwalkan Sprint 1 untuk aturan data, tetapi baru bisa diuji menyeluruh
  setelah tiket bisa dibuat di Sprint 2. Saat ini larangan hapus sudah diuji pada model.
- Story Should/Could (misalnya TT-02 tutup otomatis, TT-03 buka kembali, MD-06 CRUD kategori)
  tidak masuk tabel ini dan tidak dibangun.
