<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        $status = $this->faker->randomElement(ShipmentStatus::values());

        return [
            'tracking_number' => 'TRK-' . $this->faker->unique()->numberBetween(100000, 999999),
            'sender_name' => $this->faker->company(),
            'sender_address' => $this->faker->address(),
            'receiver_name' => $this->faker->name(),
            'receiver_address' => $this->faker->address(),
            'destination_city' => $this->faker->city(),
            'status' => $status,
        ];
    }
}
