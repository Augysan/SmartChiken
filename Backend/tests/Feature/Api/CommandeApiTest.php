<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CommandeApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_un_client_peut_passer_une_commande_et_le_total_est_calcule_par_le_serveur(): void
    {
        $produit1 = $this->creerProduit([
            'prix_produit' => 2800,
            'quantite_produit' => 10,
        ]);

        $produit2 = $this->creerProduit([
            'prix_produit' => 4000,
            'quantite_produit' => 10,
        ]);

        $this->connecterEnTantQue('CLIENT');

        $response = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit1->id_produit,
                    'quantite' => 3,
                ],
                [
                    'id_produit' => $produit2->id_produit,
                    'quantite' => 2,
                ],
            ],
            'total_commande' => 1,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.total_commande', 16400)
            ->assertJsonPath('data.statut_commande', 'EN_COURS')
            ->assertJsonCount(2, 'data.lignes');

        $this->assertDatabaseHas('commandes', [
            'total_commande' => 16400,
            'statut_commande' => 'EN_COURS',
        ]);

        $this->assertDatabaseHas('ligne_commande', [
            'id_produit' => $produit1->id_produit,
            'quantite' => 3,
            'prix_unitaire' => 2800,
        ]);

        $this->assertDatabaseHas('ligne_commande', [
            'id_produit' => $produit2->id_produit,
            'quantite' => 2,
            'prix_unitaire' => 4000,
        ]);

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit1->id_produit,
            'quantite_produit' => 7,
        ]);

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit2->id_produit,
            'quantite_produit' => 8,
        ]);
    }

    public function test_un_stock_insuffisant_annule_entierement_la_commande(): void
    {
        $produit1 = $this->creerProduit([
            'prix_produit' => 2800,
            'quantite_produit' => 10,
        ]);

        $produit2 = $this->creerProduit([
            'prix_produit' => 4000,
            'quantite_produit' => 1,
        ]);

        $this->connecterEnTantQue('CLIENT');

        $response = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit1->id_produit,
                    'quantite' => 2,
                ],
                [
                    'id_produit' => $produit2->id_produit,
                    'quantite' => 5,
                ],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('lignes.1.quantite');

        $this->assertDatabaseCount('commandes', 0);
        $this->assertDatabaseCount('ligne_commande', 0);

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit1->id_produit,
            'quantite_produit' => 10,
        ]);

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit2->id_produit,
            'quantite_produit' => 1,
        ]);
    }
    public function test_une_commande_vide_ou_contenant_un_produit_duplique_est_refusee(): void
    {
        $produit = $this->creerProduit();

        $this->connecterEnTantQue('CLIENT');

        // Une commande sans ligne
        $responseVide = $this->postJson('/api/commandes', [
            'lignes' => [],
        ]);

        $responseVide->assertUnprocessable()
            ->assertJsonValidationErrors('lignes');

        // Une commande avec le même produit deux fois
        $responseDuplique = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit->id_produit,
                    'quantite' => 2,
                ],
                [
                    'id_produit' => $produit->id_produit,
                    'quantite' => 3,
                ],
            ],
        ]);

        $responseDuplique->assertUnprocessable()
            ->assertJsonValidationErrors('lignes.1.id_produit');

        $this->assertDatabaseCount('commandes', 0);
        $this->assertDatabaseCount('ligne_commande', 0);
    }

    public function test_un_client_ne_voit_que_ses_commandes_et_le_gerant_voit_tout(): void
    {
        $produit = $this->creerProduit();

        // Alice passe une commande
        $alice = $this->connecterEnTantQue('CLIENT');

        $commandeAlice = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit->id_produit,
                    'quantite' => 1,
                ],
            ],
        ])->assertCreated();

        // Bob passe une commande
        $this->nouvelleRequete();

        $bob = $this->connecterEnTantQue('CLIENT');

        $commandeBob = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit->id_produit,
                    'quantite' => 1,
                ],
            ],
        ])->assertCreated();

        $idCommandeAlice = $commandeAlice->json('data.id_commande');
        $idCommandeBob = $commandeBob->json('data.id_commande');

        // Alice ne voit que sa commande
        $this->nouvelleRequete();
        $this->actingAs($alice);

        $responseAlice = $this->getJson('/api/commandes');

        $responseAlice->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id_commande' => $idCommandeAlice])
            ->assertJsonMissing(['id_commande' => $idCommandeBob]);

        // Alice ne peut pas consulter la commande de Bob
        $this->getJson("/api/commandes/{$idCommandeBob}")
            ->assertForbidden();

        // Le gérant peut consulter toutes les commandes
        $this->nouvelleRequete();
        $gerant = $this->creerUtilisateur('GERANT');
        $this->actingAs($gerant);

        $responseGerant = $this->getJson('/api/commandes');

        $responseGerant->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id_commande' => $idCommandeAlice])
            ->assertJsonFragment(['id_commande' => $idCommandeBob]);
    }

    public function test_un_gerant_peut_annuler_une_commande_et_restituer_le_stock(): void
    {
        $produit = $this->creerProduit([
            'quantite_produit' => 10,
        ]);

        // Un client passe une commande de 3 unités
        $client = $this->connecterEnTantQue('CLIENT');

        $responseCommande = $this->postJson('/api/commandes', [
            'lignes' => [
                [
                    'id_produit' => $produit->id_produit,
                    'quantite' => 3,
                ],
            ],
        ]);

        $responseCommande->assertCreated();

        $idCommande = $responseCommande->json('data.id_commande');

        // Vérifier que le stock est passé de 10 à 7
        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit->id_produit,
            'quantite_produit' => 7,
        ]);

        // Le client ne peut pas modifier le statut
        $this->patchJson("/api/commandes/{$idCommande}/statut", [
            'statut_commande' => 'ANNULEE',
        ])->assertForbidden();

        // Le gérant annule la commande
        $this->nouvelleRequete();
        $gerant = $this->creerUtilisateur('GERANT');
        $this->actingAs($gerant);

        $this->patchJson("/api/commandes/{$idCommande}/statut", [
            'statut_commande' => 'ANNULEE',
        ])->assertOk()
            ->assertJsonPath('data.statut_commande', 'ANNULEE');

        // Le stock doit être restitué
        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit->id_produit,
            'quantite_produit' => 10,
        ]);

        // Une commande annulée ne peut plus être livrée
        $this->patchJson("/api/commandes/{$idCommande}/statut", [
            'statut_commande' => 'LIVREE',
        ])->assertStatus(409);

        // Le statut reste ANNULEE
        $this->assertDatabaseHas('commandes', [
            'id_commande' => $idCommande,
            'statut_commande' => 'ANNULEE',
        ]);
    }
}
