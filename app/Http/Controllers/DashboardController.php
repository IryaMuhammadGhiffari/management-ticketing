<?php

namespace App\Http\Controllers;

use App\Enums\DashboardStatus;
use App\Enums\PriorityLevel;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use App\Models\Location;
use App\Models\Ticket;
use App\Services\Dashboard\TicketAnalytics;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly TicketAnalytics $analytics) {}

    private function ensureAdmin(Request $request): void
    {
        $u = $request->user();
        $allowed = false;
        if ($u && method_exists($u, 'hasAnyRole')) {
            $allowed = $u->hasAnyRole(['admin', 'super_admin', 'helpdesk', 'director']);
        }
        if (! $allowed && $u) {
            $allowed = \Illuminate\Support\Facades\DB::table('model_has_roles')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->where('model_has_roles.model_id', $u->getKey())
                ->where('model_has_roles.model_type', get_class($u))
                ->whereIn('roles.name', ['admin', 'super_admin', 'helpdesk', 'director'])
                ->exists();
        }
        if (! $allowed) {
            abort(403, 'Akses khusus admin/internal.');
        }
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin($request);
        $filters = $this->filters($request);
        $tickets = $this->filteredQuery($filters)
            ->orderByDesc('waktu_laporan')
            ->get();

        $rows = $tickets
            ->map(fn (Ticket $ticket): array => $this->toRow($ticket))
            ->all();

        $anchor = $this->monthStart($filters['bulan']);
        $trendRows = $this->trendQuery($filters, $anchor)
            ->get()
            ->map(fn (Ticket $ticket): array => [
                'reported_at' => $ticket->waktu_laporan,
                'status' => $ticket->status,
            ])
            ->all();

        return view('dashboard', [
            'filters' => $filters,
            'summary' => $this->analytics->summary($rows),
            'serviceTypes' => $this->analytics->byServiceType($rows),
            'topIssues' => $this->analytics->topIssues($rows, 5),
            'trend' => $this->analytics->monthlyTrend($trendRows, $anchor, 6),
            'tickets' => $rows,
            'monthOptions' => $this->monthOptions($filters['bulan']),
            'locationOptions' => Location::query()->orderBy('name')->pluck('name')->all(),
            'serviceTypeOptions' => ServiceType::options(),
            'statusOptions' => DashboardStatus::options(),
            'openTicketId' => $request->integer('open') ?: null,
            'csrf' => csrf_token(),
            'updateUrlTemplate' => route('dashboard.tickets.status', ['ticket' => '__ID__'], false),
            'statusSaved' => session('status_saved'),
            'currentMonth' => now()->format('Y-m'),
            'logoUrl' => asset('images/logo-egzy.png'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->ensureAdmin($request);
        $filters = $this->filters($request);
        $rows = $this->filteredQuery($filters)
            ->orderByDesc('waktu_laporan')
            ->get()
            ->map(fn (Ticket $ticket): array => $this->toRow($ticket));

        $fileName = 'tiket-egzy-'.$filters['bulan'].'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                return;
            }

            // BOM + separator hint supaya Excel (locale Indonesia) memecah kolom dengan benar.
            fwrite($output, "\xEF\xBB\xBF");
            fwrite($output, "sep=;\n");
            fputcsv($output, [
                'No. Tiket',
                'Tanggal Laporan',
                'Jenis Layanan',
                'Kendala',
                'Deskripsi',
                'Lokasi',
                'Unit',
                'Tingkat',
                'Status',
                'Pelapor',
                'Kontak',
                'Email Pelapor',
                'PIC Perbaikan',
                'Catatan',
                'Selesai Pada',
            ], ';');

            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['number'],
                    $row['date_label'],
                    $row['service_label'],
                    $row['issue'],
                    $row['description'],
                    $row['location'],
                    $row['unit'],
                    $row['priority'],
                    $row['status_label'],
                    $row['reporter'],
                    $row['contact'],
                    $row['reporter_email'],
                    $row['repair_pic'],
                    $row['notes'],
                    $row['completed_at'] ? CarbonImmutable::parse($row['completed_at'])->locale('id')->translatedFormat('d M Y H:i') : '',
                ], ';');
            }

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }


    public function egzyComments(Request $request, Ticket $ticket)
    {
        $this->ensureAdmin($request);
        $code = $ticket->external_id;
        if (!$code) return response()->json(['comments' => []]);
        $base = rtrim((string) env('EGZY_CARE_URL', 'https://egzy-care.vercel.app'), '/');
        $token = (string) env('EGZY_INTAKE_TOKEN', '');
        try {
            $res = Http::timeout(10)->withHeaders(['X-EGZY-INTAKE-TOKEN' => $token])->get($base . '/api/internal/tickets/' . urlencode($code) . '/comments');
            if (!$res->ok()) return response()->json(['comments' => [], 'error' => 'Gagal memuat komentar EGZY.']);
            return response()->json($res->json());
        } catch (\Throwable $e) {
            return response()->json(['comments' => [], 'error' => 'Gagal memuat komentar EGZY.']);
        }
    }

    public function postEgzyComment(Request $request, Ticket $ticket)
    {
        $this->ensureAdmin($request);
        $code = $ticket->external_id;
        if (!$code) return response()->json(['ok' => false, 'error' => 'Bukan tiket EGZY.'], 400);
        $data = $request->validate(['message' => ['required','string','max:2000']]);
        $base = rtrim((string) env('EGZY_CARE_URL', 'https://egzy-care.vercel.app'), '/');
        $token = (string) env('EGZY_INTAKE_TOKEN', '');
        try {
            $res = Http::timeout(10)->withHeaders(['X-EGZY-INTAKE-TOKEN' => $token])->post($base . '/api/internal/tickets/' . urlencode($code) . '/comments', [
                'message' => $data['message'],
                'user_name' => $request->user()?->name ?? 'Admin EGZY',
            ]);
            if (!$res->ok()) {
                $detail = $res->json('error');
                $msg = 'Gagal mengirim komentar.' . ($detail ? ' (' . $detail . ')' : ' [HTTP ' . $res->status() . ']');
                return response()->json(['ok' => false, 'error' => $msg], 400);
            }
            return response()->json($res->json());
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => 'Gagal mengirim komentar. (koneksi)'], 500);
        }
    }
    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->ensureAdmin($request);
        $validated = $request->validate([
            'dashboard_status' => ['required', Rule::enum(DashboardStatus::class)],
            'catatan' => ['nullable', 'string', 'max:5000'],
            'pic_perbaikan' => ['nullable', 'string', 'max:255'],
            'foto_bukti_perbaikan' => ['nullable', 'image', 'max:2048'],
        ]);

        $newStatus = DashboardStatus::from($validated['dashboard_status']);
        $oldStatus = DashboardStatus::fromTicketStatus($ticket->status);

        if ($oldStatus === null) {
            abort(422, 'Tiket yang dibatalkan tidak dapat diubah dari dashboard.');
        }

        $ticket->status = $newStatus->toTicketStatus();

        if ($newStatus === DashboardStatus::Selesai) {
            $ticket->waktu_selesai ??= now();
            $ticket->waktu_ditutup ??= now();
        } elseif ($oldStatus === DashboardStatus::Selesai) {
            $ticket->waktu_selesai = null;
            $ticket->waktu_ditutup = null;
        }

        $ticket->catatan = $validated['catatan'] ?? null;
        $ticket->pic_perbaikan = $validated['pic_perbaikan'] ?? null;

        if ($request->hasFile('foto_bukti_perbaikan')) {
            $file = $request->file('foto_bukti_perbaikan');
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $key = 'uploads/repairs/' . $ticket->id . '-' . time() . '.' . $ext;
            $base = rtrim((string) env('EGZY_CARE_URL', 'https://egzy-care.vercel.app'), '/');
            $token = (string) env('EGZY_INTAKE_TOKEN', '');
            try {
                $upload = Http::timeout(30)
                    ->withHeaders(['X-EGZY-INTAKE-TOKEN' => $token, 'Content-Type' => $mime])
                    ->withBody((string) $file->get(), $mime)
                    ->put($base . '/api/uploads/blob?key=' . urlencode($key) . '&ct=' . urlencode($mime));
                if ($upload->ok()) {
                    $ticket->foto_bukti_perbaikan = $upload->json('url') ?: ($base . '/api/uploads/blob?key=' . urlencode($key));
                } else {
                    // fallback: simpan sebagai data URI agar tidak hilang
                    $ticket->foto_bukti_perbaikan = 'data:'.$mime.';base64,'.base64_encode((string) $file->get());
                }
            } catch (\Throwable $e) {
                $ticket->foto_bukti_perbaikan = 'data:'.$mime.';base64,'.base64_encode((string) $file->get());
            }
        }

        $ticket->save();

        $syncWarning = null;
        // Sync status/PIC/bukti ke EGZY Care (jika tiket berasal dari EGZY)
        if ($ticket->external_id) {
            $base = rtrim((string) env('EGZY_CARE_URL', 'https://egzy-care.vercel.app'), '/');
            $token = (string) env('EGZY_INTAKE_TOKEN', '');
            $photoUrl = $ticket->foto_bukti_perbaikan;
            if ($photoUrl && !str_starts_with($photoUrl, 'http') && !str_starts_with($photoUrl, 'data:')) {
                $photoUrl = rtrim((string) config('app.url', env('APP_URL', '')), '/') . $photoUrl;
            }
            $payload = [
                'status' => $newStatus->value,
                'repair_pic' => $ticket->pic_perbaikan,
                'repair_photo_url' => $photoUrl,
                'admin_note' => $ticket->catatan,
            ];
            $lastError = null;
            for ($attempt = 1; $attempt <= 2; $attempt++) {
                try {
                    $res = Http::timeout(15)->withHeaders(['X-EGZY-INTAKE-TOKEN' => $token])
                        ->post($base . '/api/internal/tickets/' . urlencode($ticket->external_id) . '/status', $payload);
                    if ($res->ok()) { $lastError = null; break; }
                    $lastError = 'HTTP '.$res->status().' '.($res->json('error') ?: '');
                } catch (\Throwable $e) {
                    $lastError = $e->getMessage();
                }
                if ($attempt < 2) usleep(300000);
            }
            if ($lastError) {
                \Log::warning('EGZY sync gagal', ['ticket' => $ticket->nomor_tiket, 'external_id' => $ticket->external_id, 'error' => $lastError]);
                $syncWarning = ' Namun sinkronisasi ke EGZY gagal, coba simpan ulang.';
            }
        }

        return redirect()
            ->route('dashboard', array_merge($this->filterQuery($request), ['open' => $ticket->id]))
            ->with('status_saved', 'Tiket '.$ticket->nomor_tiket.' berhasil diperbarui.' . ($syncWarning ?? ''));
    }

    /**
     * @return array{bulan: string, jenis: string|null, lokasi: string, status: string|null}
     */
    private function filters(Request $request): array
    {
        $month = (string) $request->query('bulan', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $month) || $this->monthStart($month)->format('Y-m') !== $month) {
            $month = now()->format('Y-m');
        }

        return [
            'bulan' => $month,
            'jenis' => ServiceType::tryFrom((string) $request->query('jenis', ''))?->value,
            'lokasi' => trim((string) $request->query('lokasi', '')),
            'status' => DashboardStatus::tryFrom((string) $request->query('status', ''))?->value,
        ];
    }

    /**
     * @param  array{bulan: string, jenis: string|null, lokasi: string, status: string|null}  $filters
     */
    private function filteredQuery(array $filters): Builder
    {
        $query = Ticket::query()
            ->with(['category', 'unit.location'])
            ->where('status', '!=', TicketStatus::Cancelled->value);

        $this->applyCommonFilters($query, $filters);

        $start = $this->monthStart($filters['bulan']);

        return $query->whereBetween('waktu_laporan', [$start, $start->endOfMonth()]);
    }

    /**
     * @param  array{bulan: string, jenis: string|null, lokasi: string, status: string|null}  $filters
     */
    private function trendQuery(array $filters, CarbonImmutable $anchor): Builder
    {
        $query = Ticket::query()
            ->where('status', '!=', TicketStatus::Cancelled->value);

        $this->applyCommonFilters($query, $filters);

        return $query->whereBetween('waktu_laporan', [
            $anchor->subMonths(5)->startOfMonth(),
            $anchor->endOfMonth(),
        ]);
    }

    /**
     * @param  array{bulan: string, jenis: string|null, lokasi: string, status: string|null}  $filters
     */
    private function applyCommonFilters(Builder $query, array $filters): void
    {
        if ($filters['jenis'] !== null) {
            $type = ServiceType::from($filters['jenis']);

            $query->where(function (Builder $categoryQuery) use ($type): void {
                $categoryQuery->whereHas(
                    'category',
                    fn (Builder $category): Builder => $category->whereIn('name', $type->categoryNames())
                );

                if ($type === ServiceType::Layanan) {
                    $categoryQuery->orWhereNull('kategori_id');
                }
            });
        }

        if ($filters['lokasi'] !== '') {
            $query->whereHas(
                'unit.location',
                fn (Builder $location): Builder => $location->where('name', $filters['lokasi'])
            );
        }

        if ($filters['status'] !== null) {
            $status = DashboardStatus::from($filters['status']);

            $query->whereIn(
                'status',
                array_map(fn (TicketStatus $legacy): string => $legacy->value, $status->legacyStatuses())
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function toRow(Ticket $ticket): array
    {
        $status = DashboardStatus::fromTicketStatus($ticket->status);
        $type = ServiceType::fromCategory($ticket->category?->name);
        $level = PriorityLevel::fromPriority($ticket->prioritas);
        $reportedAt = $ticket->waktu_laporan;
        $completedAt = $ticket->waktu_selesai ?? $ticket->waktu_ditutup;

        return [
            'id' => $ticket->id,
            'number' => $ticket->nomor_tiket,
            'reported_at' => $reportedAt?->toIso8601String(),
            'date_label' => $reportedAt?->locale('id')->translatedFormat('d M Y') ?? '—',
            'service_type' => $type->value,
            'service_label' => $type->label(),
            'service_color' => $type->color(),
            'issue' => $ticket->category?->subcategory ?: ($ticket->category?->name ?: 'Tanpa kategori'),
            'location' => $ticket->unit?->location?->name ?? '—',
            'unit' => $ticket->unit?->serial_number ?? '—',
            'priority' => $level->value,
            'priority_color' => $level->color(),
            'status' => $status?->value ?? DashboardStatus::Baru->value,
            'status_label' => $status?->label() ?? DashboardStatus::Baru->label(),
            'status_color' => $status?->color() ?? DashboardStatus::Baru->color(),
            'description' => $ticket->deskripsi,
            'reporter' => $ticket->pelapor_nama,
            'contact' => $ticket->pelapor_kontak,
            'reporter_email' => $ticket->pelapor_email,
            'photo' => $ticket->foto_url,
            'repair_photo' => $ticket->foto_bukti_perbaikan,
            'repair_pic' => $ticket->pic_perbaikan,
            'notes' => $ticket->catatan,
            'completed_at' => $completedAt?->toIso8601String(),
            'category' => $ticket->category?->name,
            'lat' => $ticket->lat !== null ? (float) $ticket->lat : null,
            'lng' => $ticket->lng !== null ? (float) $ticket->lng : null,
            'akurasi_m' => $ticket->akurasi_m !== null ? (float) $ticket->akurasi_m : null,
            'external_id' => $ticket->external_id,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function monthOptions(string $selected): array
    {
        $options = [];
        $cursor = now()->startOfMonth();

        for ($i = 0; $i < 12; $i++) {
            $month = $cursor->copy()->subMonths($i);
            $options[$month->format('Y-m')] = $month->locale('id')->translatedFormat('F Y');
        }

        if (! array_key_exists($selected, $options)) {
            $options[$selected] = $this->monthStart($selected)->locale('id')->translatedFormat('F Y');
        }

        return $options;
    }

    private function monthStart(string $month): CarbonImmutable
    {
        $date = CarbonImmutable::createFromFormat('!Y-m', $month);

        if ($date === false || $date->format('Y-m') !== $month) {
            return now()->startOfMonth();
        }

        return $date->startOfMonth();
    }

    /**
     * @return array<string, string>
     */
    private function filterQuery(Request $request): array
    {
        return array_filter([
            'bulan' => (string) $request->input('bulan', ''),
            'jenis' => (string) $request->input('jenis', ''),
            'lokasi' => (string) $request->input('lokasi', ''),
            'status' => (string) $request->input('status', ''),
        ], fn (string $value): bool => $value !== '');
    }
}
