<?php

namespace Database\Factories;

use App\Models\Blocs;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produits>
 */
class ProduitsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label_produit' => fake()->randomElement([
                'Aliment pondeuse',
                'Poulet de chair',
                'Œufs frais',
                'Fientes de poule',
                'Aliment démarrage',
                'Aliment croissance',
            ]),

            'description_produit' => fake()->paragraph(),

            'type_produit' => fake()->randomElement([
                'OEUF',
                'POULE',
                'DECHET',
                'NUTRITION',
            ]),

            'quantite_produit' => fake()->numberBetween(10, 1000),

            'prix_produit' => fake()->randomFloat(2, 100, 50000),

            'id_user' => User::factory(),

            'id_bloc' => Blocs::factory(),
        ];
    }

    public function deType(string $type): static
    {
        return $this->state(fn(array $attributes) => [
            'type_produit' => $type,
        ]);
    }

    public function enRupture(): static
    {
        return $this->state(fn(array $attributes) => [
            'quantite_produit' => 0,
        ]);
    }
}
