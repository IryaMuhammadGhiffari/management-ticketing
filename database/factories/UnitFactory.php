<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        return [
            'serial_number' => strtoupper(fake()->unique()->bothify('KOS-##??####')),
            'type' => 'Kiosk 21 inci',
            'location_id' => Location::factory(),
            'bast_date' => now()->subMonths(6)->toDateString(),
            'service_end_date' => now()->addMonths(6)->toDateString(),
            'service_status' => 'include',
            'app_version' => '1.0.0',
            'mdm_id' => null,
            'is_active' => true,
        ];
    }

    public function ended(): static
    {
        return $this->state(fn () => [
            'bast_date' => now()->subYears(2)->toDateString(),
            'service_end_date' => now()->subYear()->toDateString(),
        ]);
    }
}
