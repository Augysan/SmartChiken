<?php

namespace Database\Seeders;

//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vaccins;
use App\Models\Blocs;
use App\Models\Produits;
use App\Models\Commandes;

class FermeDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gerant = User::where('login_user', 'gerant')->firstOrFail();

        $vaccins = Vaccins::factory()->count(6)->create();

        Blocs::factory()->count(5)->create()->each(function (Blocs $bloc) use ($vaccins, $gerant) {
            $bloc->vaccins()->attach($vaccins->random(2)->pluck('id_vaccin'));
            Produits::factory()->count(12)->create([
                'id_bloc' => $bloc->id_bloc,
                'id_user' => $gerant->id_user,
            ]);
        });
        Produits::inRandomOrder()->limit(5)->update([
            'quantite_produit' => 0,
        ]);

        User::factory()->count(10)->avecRole('CLIENT')->create()->each(
            fn(User $client) => Commandes::factory()
                ->count(3)
                ->avecLignes(rand(1, 3))
                ->create(['id_user' => $client->id_user])
        );
    }
}
