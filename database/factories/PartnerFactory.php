<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    protected $model = Partner::class;

    public function definition(): array
    {
        return [
            'name' => 'Mitra '.fake()->unique()->company(),
            'regency' => fake()->city(),
            'pic_name' => fake()->name(),
            'pic_phone' => '08'.fake()->numerify('##########'),
            'has_written_permission' => false,
            'is_active' => true,
        ];
    }
}
