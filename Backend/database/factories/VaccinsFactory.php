<?php

namespace Database\Factories;

use App\Models\Vaccins;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vaccins>
 */
class VaccinsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label_vaccin' => fake()->unique()->randomElement([
                'Newcastle',
                'Gumboro',
                'Bronchite infectieuse',
                'Variole aviaire',
                'Marek',
                'Coccidiose',
                'Salmonellose',
                'Colibacillose',
                'Pasteurellose',
                'Laryngotrachéite infectieuse',
                'Encéphalomyélite aviaire',
                'Rhinotrachéite aviaire',
                'Coryza infectieux',
                'Ténosynovite virale',
                'Anémie infectieuse aviaire',
                'Hépatite à inclusion',
                'Syndrome de la tête enflée',
                'E. coli aviaire',
                'Pneumovirus aviaire',
                'Hépatite virale du canard',
                'Grippe aviaire H5',
                'Grippe aviaire H9',
                'Newcastle inactivé',
                'Gumboro inactivé',
                'Bronchite infectieuse inactivée',
            ]),
            'prix_vaccin' => fake()->numberBetween(500, 15000),
        ];
    }
}
