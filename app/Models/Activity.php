<?php

namespace App\Models;

use App\Enums\HandlingType;
use App\Enums\Priority;
use App\Enums\ResponsibleParty;
use App\Enums\TicketStatus;
use DomainException;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

/**
 * Audit log bersifat tambah-saja. Model ini menolak perubahan dan penghapusan
 * supaya aturan US-AU-01 tidak hanya bergantung pada antarmuka.
 */
class Activity extends SpatieActivity
{
    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new DomainException('Audit log tidak boleh diubah.');
        });

        static::deleting(function (): void {
            throw new DomainException('Audit log tidak boleh dihapus.');
        });
    }

    /**
     * Ringkasan nilai sebelum dan sesudah untuk ditampilkan di tabel audit.
     */
    public function getPerubahanAttribute(): string
    {
        $old = (array) ($this->properties['old'] ?? []);
        $new = (array) ($this->properties['attributes'] ?? []);

        if ($new === []) {
            return '-';
        }

        $changes = [];

        foreach ($new as $field => $value) {
            $before = $old[$field] ?? null;

            if ($before === $value || $field === 'updated_at') {
                continue;
            }

            $changes[] = self::fieldLabel($field).': '.self::displayValue($field, $before).' → '.self::displayValue($field, $value);
        }

        return $changes === [] ? '-' : implode('; ', $changes);
    }

    private static function fieldLabel(string $field): string
    {
        return match ($field) {
            'nomor_tiket' => 'Nomor tiket',
            'pelapor_nama' => 'Pelapor',
            'pelapor_kontak' => 'Kontak pelapor',
            'prioritas' => 'Prioritas',
            'status' => 'Status',
            'status_penanganan' => 'Jenis penanganan',
            'pihak_penyebab' => 'Pihak penyebab',
            'deskripsi' => 'Deskripsi',
            'penyebab' => 'Penyebab',
            'waktu_respons_awal' => 'Respons awal',
            'waktu_selesai' => 'Selesai dikerjakan',
            'waktu_ditutup' => 'Ditutup',
            'dalam_masa_layanan' => 'Dalam masa layanan',
            'dihitung_sla' => 'Dihitung SLA',
            default => $field,
        };
    }

    private static function displayValue(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return 'kosong';
        }

        return match ($field) {
            'status' => TicketStatus::tryFrom((string) $value)?->getLabel() ?? (string) $value,
            'prioritas' => Priority::tryFrom((string) $value)?->getLabel() ?? (string) $value,
            'status_penanganan' => HandlingType::tryFrom((string) $value)?->getLabel() ?? (string) $value,
            'pihak_penyebab' => ResponsibleParty::tryFrom((string) $value)?->getLabel() ?? (string) $value,
            'sumber' => match ((string) $value) {
                'whatsapp_manual' => 'WhatsApp (manual)',
                default => (string) $value,
            },
            'jalur' => match ((string) $value) {
                'lengkap' => 'Lengkap',
                'cepat' => 'Cepat',
                default => (string) $value,
            },
            'dalam_masa_layanan', 'dihitung_sla' => ((bool) $value) ? 'Ya' : 'Tidak',
            'waktu_respons_awal', 'waktu_selesai', 'waktu_ditutup' => Carbon::parse($value)->translatedFormat('d M Y H:i'),
            default => is_scalar($value) ? (string) $value : (string) json_encode($value),
        };
    }
}
