<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['individual', 'business']);

        return [
            'company_id' => 1,
            'client_type' => $type,
            'legal_name' => $type === 'business' ? fake()->company() : fake()->name(),
            'tax_id' => strtoupper(fake()->bothify('???######??#')),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'default_rate_tier_id' => null,
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
        ];
    }
}
