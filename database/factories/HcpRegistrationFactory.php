<?php

namespace Database\Factories;

use App\Models\HcpRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HcpRegistration>
 */
class HcpRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'hospital' => fake()->company().' Hospital',
            'scfhs_number' => fake()->numerify('##########'),
            'phone_number' => fake()->numerify('+9665########'),
            'email' => fake()->unique()->safeEmail(),
            'confirmed_at' => now(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
