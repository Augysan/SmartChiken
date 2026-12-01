<?php

namespace Database\Factories;

use App\Models\Users;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Users>
 */
class UsersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'nom_user'=>fake()->name(),
        'phone_user'=>fake()->phoneNumber(),
        'email_user'=>fake()->unique()->safeEmail(),
        'sexe_user'=>fake()->strin,
        'login_user'=>fake(),
        'pwd_user'=>fake()->bcrypt(),
        'statut_user'=>fake()
        ];
    }
}
