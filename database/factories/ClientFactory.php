<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'name' => 'Bapenda '.fake()->unique()->city(),
            'regency' => fake()->city(),
            'province' => 'Sumatera Barat',
            'pic_name' => fake()->name(),
            'pic_phone' => '08'.fake()->numerify('##########'),
            'whatsapp_group_name' => 'Grup '.fake()->word(),
            'is_active' => true,
        ];
    }
}
