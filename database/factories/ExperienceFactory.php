<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Experience>
 */
class ExperienceFactory extends Factory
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
            'user_id' => \App\Models\User::factory(),
            'competence_id' => \App\Models\Competence::factory(),
        ];
    }
}
