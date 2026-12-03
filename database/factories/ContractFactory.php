<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'pks_number' => 'PKS/'.fake()->unique()->numerify('####/2026'),
            'starts_at' => now()->subMonth()->toDateString(),
            'ends_at' => now()->addYear()->toDateString(),
            'status' => 'include',
            'calculation_basis' => 'work_hours',
            'service_months' => 12,
            'media_communication' => 'WhatsApp',
        ];
    }
}
