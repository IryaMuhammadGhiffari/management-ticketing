<?php

namespace Database\Factories;

use App\Enums\Priority;
use App\Models\Contract;
use App\Models\ContractSlaTarget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContractSlaTarget>
 */
class ContractSlaTargetFactory extends Factory
{
    protected $model = ContractSlaTarget::class;

    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory(),
            'priority' => Priority::P3,
            'response_work_hours' => 2,
            'internal_resolution_work_hours' => null,
        ];
    }
}
