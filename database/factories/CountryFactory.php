<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Country>
 */
class CountryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'       => $this->faker->text(25),
            'iso_2'      => $this->faker->randomNumber(2, true),
            'iso_3'      => $this->faker->randomNumber(3, true),
            'iso_number' => $this->faker->randomNumber(2, true),
            'phone_code' => $this->faker->randomNumber(2, true),
        ];
    }
}
