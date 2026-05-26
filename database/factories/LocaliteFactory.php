<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Localite>
 */
class LocaliteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Vous pouvez remplacer les valeurs par des générateurs aléatoires
            'nom' => $this->faker->city(),
            'region_id' => \App\Models\Region::factory(),
        ];
    }
}
