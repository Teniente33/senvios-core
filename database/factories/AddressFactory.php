<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'country_id' => 1,
            'state_id' => 1,
            'municipality_id' => 1,
            'postal_code_id' => 1,
            'neighborhood_id' => null,
            'street' => fake()->streetName(),
            'external_number' => fake()->buildingNumber(),
            'internal_number' => null,
            'references' => fake()->sentence(6),
        ];
    }
}
