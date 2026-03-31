<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatusLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'status' => $this->faker->randomElement(ShipmentStatus::values()),
            'location' => $this->faker->city(),
            'created_at' => $this->faker->dateTimeBetween('-10 days', 'now'),
        ];
    }
}
