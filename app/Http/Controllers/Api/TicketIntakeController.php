<?php

namespace App\Http\Controllers\Api;

use App\Enums\Priority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\Unit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketIntakeController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $expected = (string) config('services.egzy_intake.token', env('EGZY_INTAKE_TOKEN', ''));
        $provided = (string) $request->header('X-EGZY-INTAKE-TOKEN', $request->bearerToken() ?? '');

        if ($expected === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $data = $request->validate([
            'external_id' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'jenis_layanan' => ['nullable', 'string', 'max:100'],
            'kendala' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'prioritas' => ['nullable', 'string', Rule::in(['Low', 'Medium', 'High', 'Critical', 'P1', 'P2', 'P3', 'P4'])],
            'pelapor_nama' => ['required', 'string', 'max:255'],
            'pelapor_kontak' => ['nullable', 'string', 'max:50'],
            'pelapor_email' => ['nullable', 'email', 'max:255'],
            'foto_url' => ['nullable', 'string', 'max:2048'],
            'waktu_laporan' => ['nullable', 'date'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'akurasi_m' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ]);

        if (! empty($data['external_id'])) {
            $existing = Ticket::query()->where('external_id', $data['external_id'])->first();
            if ($existing) {
                return response()->json([
                    'ok' => true,
                    'duplicate' => true,
                    'ticket_id' => $existing->id,
                    'nomor_tiket' => $existing->nomor_tiket,
                ], 200);
            }
        }

        $serial = trim((string) ($data['serial_number'] ?? ''));
        $unit = null;
        if ($serial !== '') {
            $unit = Unit::query()->where('serial_number', $serial)->first();
        }
        if (! $unit) {
            $unit = Unit::query()->where('serial_number', 'WEB-INTAKE')->first();
        }
        if (! $unit) {
            return response()->json([
                'message' => 'Unit intake fallback (WEB-INTAKE) tidak ditemukan.',
                'errors' => ['serial_number' => ['Serial kiosk tidak ditemukan dan fallback WEB-INTAKE belum disiapkan.']],
            ], 422);
        }

        $category = $this->resolveCategory($data['jenis_layanan'] ?? null, $data['kendala']);
        $priority = $this->mapPriority($data['prioritas'] ?? null);

        $ticket = DB::transaction(function () use ($data, $unit, $category, $priority) {
            $ticket = new Ticket;
            $ticket->nomor_tiket = $this->generateNomorTiket();
            $ticket->external_id = $data['external_id'] ?? null;
            $ticket->unit_id = $unit->id;
            $ticket->kategori_id = $category?->id;
            $ticket->deskripsi = $data['deskripsi'];
            $ticket->waktu_laporan = $data['waktu_laporan'] ?? now();
            $ticket->waktu_input = now();
            $ticket->pelapor_nama = $data['pelapor_nama'];
            $ticket->pelapor_kontak = $data['pelapor_kontak'] ?? null;
            $ticket->pelapor_email = $data['pelapor_email'] ?? null;
            $ticket->foto_url = $data['foto_url'] ?? null;
            $ticket->lat = isset($data['lat']) ? (float) $data['lat'] : null;
            $ticket->lng = isset($data['lng']) ? (float) $data['lng'] : null;
            $ticket->akurasi_m = isset($data['akurasi_m']) ? (float) $data['akurasi_m'] : null;
            $ticket->jalur = 'lengkap';
            $ticket->sumber = 'web_intake';
            $ticket->prioritas = $priority;
            $ticket->status = TicketStatus::New;
            $ticket->dalam_masa_layanan = true;
            $ticket->dihitung_sla = true;
            $ticket->jumlah_reopen = 0;
            $ticket->save();

            return $ticket;
        });

        return response()->json([
            'ok' => true,
            'duplicate' => false,
            'ticket_id' => $ticket->id,
            'nomor_tiket' => $ticket->nomor_tiket,
            'status' => $ticket->status->value,
        ], 201);
    }

    private function resolveCategory(?string $jenisLayanan, string $kendala): ?Category
    {
        $kendala = trim($kendala);
        if ($kendala !== '') {
            $bySub = Category::query()->where('subcategory', $kendala)->first();
            if ($bySub) {
                return $bySub;
            }
        }

        $map = [
            'Perangkat keras' => 'Perangkat keras',
            'Aplikasi' => 'Aplikasi kiosk',
            'Pembayaran' => 'Transaksi',
            'Jaringan' => 'Jaringan dan M2M',
            'Layanan' => 'Permintaan layanan',
        ];
        $name = $map[trim((string) $jenisLayanan)] ?? null;
        if ($name) {
            $byName = Category::query()->where('name', $name)->whereNull('subcategory')->first()
                ?? Category::query()->where('name', $name)->first();
            if ($byName) {
                return $byName;
            }
        }

        return Category::query()->where('name', 'Layanan umum')->first();
    }

    private function mapPriority(?string $value): Priority
    {
        return match (trim((string) $value)) {
            'Critical', 'P1' => Priority::P1,
            'High', 'P2' => Priority::P2,
            'Medium', 'P3', '' => Priority::P3,
            'Low', 'P4' => Priority::P4,
            default => Priority::P3,
        };
    }

    private function generateNomorTiket(): string
    {
        $prefix = 'TKT-'.now()->format('y').now()->format('m').'-';
        $last = Ticket::query()->where('nomor_tiket', 'like', $prefix.'%')->orderByDesc('id')->first();
        $sequence = $last !== null ? ((int) substr($last->nomor_tiket, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}

