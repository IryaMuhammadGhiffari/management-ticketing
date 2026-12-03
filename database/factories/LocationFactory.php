<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'name' => 'Kantor '.fake()->unique()->city(),
            'address' => fake()->streetAddress(),
            'regency' => fake()->city(),
            'province' => 'Sumatera Barat',
            'latitude' => fake()->latitude(-4, 0),
            'longitude' => fake()->longitude(98, 101),
            'is_active' => true,
        ];
    }

    public function unmapped(): static
    {
        return $this->state(fn () => [
            'latitude' => null,
            'longitude' => null,
        ]);
    }
}
