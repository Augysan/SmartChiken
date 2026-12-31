<?php

namespace Database\Factories;

use App\Models\Blocs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blocs>
 */
class BlocsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label_bloc' => 'Bloc-' . fake()->unique()->numerify('######'),
        ];
    }
}
