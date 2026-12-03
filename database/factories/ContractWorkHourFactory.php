<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\ContractWorkHour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContractWorkHour>
 */
class ContractWorkHourFactory extends Factory
{
    protected $model = ContractWorkHour::class;

    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory(),
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '16:00',
        ];
    }
}
