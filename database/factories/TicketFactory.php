<?php

namespace Database\Factories;

use App\Enums\Priority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $reportedAt = now()->subHours(2);

        return [
            'nomor_tiket' => 'TKT-'.now()->format('ym').'-'.fake()->unique()->numerify('####'),
            'unit_id' => Unit::factory(),
            'deskripsi' => fake()->sentence(),
            'waktu_laporan' => $reportedAt,
            'waktu_input' => $reportedAt->copy()->addMinutes(10),
            'pelapor_nama' => fake()->name(),
            'pelapor_kontak' => '08'.fake()->numerify('##########'),
            'jalur' => 'lengkap',
            'prioritas' => Priority::P3,
            'status' => TicketStatus::New,
            'sumber' => 'whatsapp_manual',
            'dalam_masa_layanan' => true,
            'dihitung_sla' => true,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::Cancelled,
            'alasan_pembatalan' => 'Duplikat laporan.',
        ]);
    }
}
