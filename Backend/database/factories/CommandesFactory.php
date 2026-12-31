<?php

namespace Database\Factories;

use App\Models\Commandes;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commandes>
 */
class CommandesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date_commande' => fake()->dateTimeBetween('-1 year', 'now'),

            // 70 % livrées, 20 % en cours, 10 % annulées
            'statut_commande' => fake()->randomElement(
                array_merge(
                    array_fill(0, 7, 'LIVREE'),
                    array_fill(0, 2, 'EN_COURS'),
                    ['ANNULEE']
                )
            ),

            // Le total sera calculé après la création des lignes.
            'total_commande' => 0,

            'id_user' => User::factory(),
        ];
    }

    /**
     * Crée des lignes pour la commande et calcule son total.
     */
    public function avecLignes(int $nombre = 2): static
    {
        return $this->afterCreating(
            function (Commandes $commande) use ($nombre) {

                // Récupérer des produits existants, sans doublons.
                $produits = Produits::inRandomOrder()
                    ->limit($nombre)
                    ->get();

                // Calculer le nombre de produits manquants.
                $manquants = $nombre - $produits->count();

                // Générer uniquement les produits manquants.
                if ($manquants > 0) {
                    $nouveauxProduits = Produits::factory()
                        ->count($manquants)
                        ->create();

                    $produits = $produits->concat($nouveauxProduits);
                }
                $total = 0;

                foreach ($produits as $produit) {
                    $quantite = fake()->numberBetween(1, 10);

                    $commande->lignes()->create([
                        'id_produit' => $produit->id_produit,
                        'quantite' => $quantite,
                        'prix_unitaire' => $produit->prix_produit,
                    ]);

                    $total += $quantite * (float) $produit->prix_produit;
                }

                $commande->update([
                    'total_commande' => (int) round($total),
                ]);
            }
        );
    }
}
