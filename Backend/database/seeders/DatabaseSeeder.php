<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email_user' => 'test@example.com'],
            [
                'nom_user' => 'Test User',
                'password_user' => 'password',
            ],
        );

        $this->call([
            RolesSeeder::class,
            AdminSeeder::class,
            FermeDemoSeeder::class,
        ]);
    }
}
