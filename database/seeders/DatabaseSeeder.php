<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vaccin;
use App\Models\Users;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        //Vaccin::factory()->count(15)->create();
        $this->call([
            UsersSeeder::class,
        ]);
    }
}
