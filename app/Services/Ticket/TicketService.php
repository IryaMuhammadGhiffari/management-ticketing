<?php

namespace App\Services\Ticket;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Pencatatan tiket dari laporan WhatsApp lewat form tiket (US-TK-01, TK-01).
 *
 * Titik awal SLA tetap `waktu_laporan`, bukan `waktu_input`.
 */
class TicketService
{
    public function create(array $attributes, User $createdBy): Ticket
    {
        $validator = Validator::make($attributes, [
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'deskripsi' => ['required', 'string'],
            'waktu_laporan' => ['required', 'date'],
            'pelapor_nama' => ['required', 'string'],
        ], [
            'unit_id' => 'Unit wajib dipilih.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $ticket = Ticket::create([
            'nomor_tiket' => $this->generateNomorTiket(),
            'unit_id' => (int) $attributes['unit_id'],
            'deskripsi' => $attributes['deskripsi'],
            'waktu_laporan' => $attributes['waktu_laporan'],
            'waktu_input' => now(),
            'pelapor_nama' => $attributes['pelapor_nama'],
            'pelapor_kontak' => $attributes['pelapor_kontak'] ?? null,
            'jalur' => $attributes['jalur'] ?? 'lengkap',
            'sumber' => 'whatsapp_manual',
            'dalam_masa_layanan' => true,
            'dihitung_sla' => true,
            'jumlah_reopen' => 0,
            'status' => TicketStatus::New,
        ]);

        return $ticket->fresh();
    }

    /**
     * Nomor tiket otomatis: `TKT-YYMM-0001`, berurutan per bulan dan tidak
     * pernah dipakai ulang (termasuk tiket yang dibatalkan, karena barisnya
     * tidak pernah dihapus).
     */
    private function generateNomorTiket(): string
    {
        $prefix = 'TKT-'.now()->format('y').now()->format('m').'-';

        $last = Ticket::query()
            ->where('nomor_tiket', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $sequence = $last !== null ? (int) substr($last->nomor_tiket, strlen($prefix)) + 1 : 1;

        return $prefix.sprintf('%04d', $sequence);
    }
}
