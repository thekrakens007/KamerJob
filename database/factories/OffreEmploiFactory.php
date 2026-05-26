<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OffreEmploi>
 */
class OffreEmploiFactory extends Factory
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
            'titre' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'salaire' => $this->faker->randomNumber(5),
            'date_publication' => $this->faker->date(),
            'localite_id' => \App\Models\Localite::factory(),
            'user_id' => \App\Models\User::factory(),
            'categorie_id' => \App\Models\Categorie::factory(),

        ];
    }
}
