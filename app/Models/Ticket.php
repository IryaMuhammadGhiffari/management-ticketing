<?php

namespace App\Models;

use App\Enums\HandlingType;
use App\Enums\Priority;
use App\Enums\ResponsibleParty;
use App\Enums\TicketStatus;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Tiket tidak pernah boleh dihapus (US-AU-02). Pembatalan dilakukan lewat
 * perubahan status dan alasan, bukan penghapusan baris.
 */
class Ticket extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nomor_tiket',
        'unit_id',
        'parent_ticket_id',
        'deskripsi',
        'waktu_laporan',
        'waktu_input',
        'pelapor_nama',
        'pelapor_kontak',
        'pelapor_email',
        'external_id',
        'jalur',
        'kategori_id',
        'penyebab',
        'pihak_penyebab',
        'prioritas',
        'status',
        'status_penanganan',
        'penanggung_jawab_id',
        'sumber',
        'dalam_masa_layanan',
        'dihitung_sla',
        'waktu_pesan_status_terkirim',
        'waktu_respons_awal',
        'waktu_selesai',
        'waktu_ditutup',
        'alasan_pembatalan',
        'catatan',
        'foto_url',
        'pic_perbaikan',
        'foto_bukti_perbaikan',
        'lat',
        'lng',
        'akurasi_m',
    ];

    protected function casts(): array
    {
        return [
            'waktu_laporan' => 'datetime',
            'waktu_input' => 'datetime',
            'waktu_pesan_status_terkirim' => 'datetime',
            'waktu_respons_awal' => 'datetime',
            'waktu_selesai' => 'datetime',
            'waktu_ditutup' => 'datetime',
            'prioritas' => Priority::class,
            'status' => TicketStatus::class,
            'pihak_penyebab' => ResponsibleParty::class,
            'status_penanganan' => HandlingType::class,
            'dalam_masa_layanan' => 'boolean',
            'dihitung_sla' => 'boolean',
            'jumlah_reopen' => 'integer',
            'lat' => 'float',
            'lng' => 'float',
            'akurasi_m' => 'float',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_ticket_id');
    }

    /**
     * Riwayat perubahan tiket untuk ditampilkan di halaman detail (US-AU-01).
     */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    /**
     * Menolak semua upaya penghapusan, termasuk lewat perintah administrasi.
     */
    protected static function booted(): void
    {
        static::deleting(function (): void {
            throw new DomainException(
                'Tiket tidak boleh dihapus. Batalkan tiket dengan alasan agar jejaknya tetap tersimpan.'
            );
        });
    }
}
