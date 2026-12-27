<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProduitApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_catalogue_est_public_et_pagine(): void
    {
        foreach (range(1, 25) as $i) {
            $this->creerProduit();
        }

        $this->getJson('/api/produits?per_page=10')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 25)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id_produit',
                        'label_produit',
                        'prix_produit',
                        'bloc',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_les_filtres_du_catalogue_fonctionnent(): void
    {
        $bloc = $this->creerBloc();

        $this->creerProduit([
            'label_produit' => 'Poulet premium',
            'type_produit' => 'POULE',
            'prix_produit' => 5000,
            'quantite_produit' => 20,
            'id_bloc' => $bloc->id_bloc,
        ]);

        $this->creerProduit([
            'label_produit' => 'Aliment volaille',
            'type_produit' => 'NUTRITION',
            'prix_produit' => 15000,
            'quantite_produit' => 0,
            'id_bloc' => $bloc->id_bloc,
        ]);

        $this->getJson('/api/produits?type=POULE&prix_max=10000&en_stock=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.label_produit', 'Poulet premium');
    }

    public function test_un_filtre_invalide_renvoie_une_erreur_422(): void
    {
        $this->getJson('/api/produits?type=INCONNU')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type']);
    }

    public function test_un_produit_inexistant_renvoie_404(): void
    {
        $this->getJson('/api/produits/999999')
            ->assertNotFound();
    }

    public function test_un_visiteur_ne_peut_pas_ajouter_un_produit(): void
    {
        $bloc = $this->creerBloc();

        $this->postJson('/api/produits', [
            'label_produit' => 'Poulet de chair',
            'description_produit' => 'Poulet prêt à vendre',
            'prix_produit' => 5000,
            'quantite_produit' => 20,
            'type_produit' => 'POULE',
            'id_bloc' => $bloc->id_bloc,
        ])->assertUnauthorized();
    }

    public function test_un_client_ne_peut_pas_ajouter_un_produit(): void
    {
        $this->connecterEnTantQue('CLIENT');

        $bloc = $this->creerBloc();

        $this->postJson('/api/produits', [
            'label_produit' => 'Poulet de chair',
            'description_produit' => 'Poulet prêt à vendre',
            'prix_produit' => 5000,
            'quantite_produit' => 20,
            'type_produit' => 'POULE',
            'id_bloc' => $bloc->id_bloc,
        ])->assertForbidden();
    }

    public function test_un_gerant_peut_ajouter_un_produit(): void
    {
        $gerant = $this->connecterEnTantQue('GERANT');
        $bloc = $this->creerBloc();

        $this->postJson('/api/produits', [
            'label_produit' => 'Poulet de chair',
            'description_produit' => 'Poulet prêt à vendre',
            'prix_produit' => 5000,
            'quantite_produit' => 20,
            'type_produit' => 'POULE',
            'id_bloc' => $bloc->id_bloc,
        ])
            ->assertCreated()
            ->assertJsonPath('data.label_produit', 'Poulet de chair')
            ->assertJsonPath('data.id_bloc', $bloc->id_bloc);

        $this->assertDatabaseHas('produits', [
            'label_produit' => 'Poulet de chair',
            'id_user' => $gerant->id_user,
        ]);
    }


    public function test_la_creation_refuse_les_donnees_invalides(): void
    {
        $this->connecterEnTantQue('GERANT');

        $response = $this->postJson('/api/produits', [
            'label_produit' => '',
            'description_produit' => 'Description valide',
            'prix_produit' => -100,
            'quantite_produit' => 10,
            'type_produit' => 'INCONNU',
            'id_bloc' => 999999,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'label_produit',
                'prix_produit',
                'type_produit',
                'id_bloc',
            ]);
    }


    public function test_un_gerant_peut_modifier_et_supprimer_un_produit(): void
    {
        $this->connecterEnTantQue('GERANT');

        $produit = $this->creerProduit();

        // Modification du produit
        $response = $this->putJson("/api/produits/{$produit->id_produit}", [
            'label_produit' => 'Poulet amélioré',
            'description_produit' => 'Description mise à jour',
            'prix_produit' => 3500,
            'quantite_produit' => 150,
            'type_produit' => 'POULE',
            'id_bloc' => $produit->id_bloc,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.label_produit', 'Poulet amélioré');

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit->id_produit,
            'label_produit' => 'Poulet amélioré',
            'prix_produit' => 3500,
        ]);

        // Suppression du produit
        $this->deleteJson("/api/produits/{$produit->id_produit}")
            ->assertNoContent();

        $this->assertDatabaseMissing('produits', [
            'id_produit' => $produit->id_produit,
        ]);
    }
}
