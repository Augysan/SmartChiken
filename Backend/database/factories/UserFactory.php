<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Roles;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    private static ?string $motDePasse = null;

    public function definition(): array
    {
        $login = fake()->unique()->numerify('user########');

        return [
            'nom_user' => fake()->lastName(),
            'prenom_user' => fake()->firstName(),
            'email_user' => $login . '@example.test',
            'phone_user' => fake()->optional()->numerify('6#########'),
            'sexe' => fake()->randomElement(['M', 'F']),
            'login_user' => $login,
            'password_user' =>self::$motDePasse ??= Hash::make('password'),
            'statut_user' => 'ACTIF',
        ];
    }

    public function suspendu(): static
    {
        return $this->state(['statut_user' => 'SUSPENDU']);
    }

    /** User::factory()->avecRole('GERANT')->create() */
    public function avecRole(string $libelle): static
    {
        return $this->afterCreating(function (User $user) use ($libelle) {
            $role = Roles::firstOrCreate(['label' => $libelle]);
            $user->roles()->attach($role->id_role);
        });
    }
}
