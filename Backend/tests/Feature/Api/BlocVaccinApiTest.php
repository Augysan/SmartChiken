<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlocVaccinApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_n_a_pas_acces_aux_blocs(): void
    {
        $this->connecterEnTantQue('CLIENT');

        $this->getJson('/api/blocs')
            ->assertForbidden();
    }

    public function test_crud_d_un_bloc(): void
    {
        $this->connecterEnTantQue('GERANT');

        // Création d'un bloc
        $this->postJson('/api/blocs', [
            'label_bloc' => 'Bloc Test',
        ])
            ->assertCreated()
            ->assertJsonPath('data.label_bloc', 'Bloc Test');

        $bloc = \App\Models\Blocs::where('label_bloc', 'Bloc Test')->firstOrFail();

        // Vérification de l'unicité du label
        $this->postJson('/api/blocs', [
            'label_bloc' => 'Bloc Test',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('label_bloc');

        // Modification du bloc
        $this->putJson("/api/blocs/{$bloc->id_bloc}", [
            'label_bloc' => 'Bloc Modifie',
        ])
            ->assertOk()
            ->assertJsonPath('data.label_bloc', 'Bloc Modifie');

        // Consultation de la liste des blocs
        $this->getJson('/api/blocs')
            ->assertOk()
            ->assertJsonPath('data.0.nombre_produits', 0);

        // Suppression du bloc
        $this->deleteJson("/api/blocs/{$bloc->id_bloc}")
            ->assertNoContent();
    }

    public function test_on_ne_supprime_pas_un_bloc_qui_contient_des_produits(): void
    {
        $this->connecterEnTantQue('GERANT');

        $bloc = $this->creerBloc('Bloc avec produits');

        $produit = $this->creerProduit([
            'id_bloc' => $bloc->id_bloc,
        ]);

        $this->deleteJson("/api/blocs/{$bloc->id_bloc}")
            ->assertStatus(409);

        $this->assertDatabaseHas('produits', [
            'id_produit' => $produit->id_produit,
            'id_bloc' => $bloc->id_bloc,
        ]);
    }

    public function test_vacciner_un_bloc_puis_retirer_le_vaccin(): void
    {
        $this->connecterEnTantQue('GERANT');

        $bloc = $this->creerBloc('Bloc Vaccination');
        $vaccin = $this->creerVaccin([
            'label_vaccin' => 'Newcastle',
        ]);

        // Associer le vaccin au bloc
        $this->postJson("/api/blocs/{$bloc->id_bloc}/vaccins", [
            'id_vaccin' => $vaccin->id_vaccin,
        ])
            ->assertCreated()
            ->assertJsonPath('data.vaccins.0.label_vaccin', 'Newcastle');

        // Vérifier l'absence de doublon
        $this->postJson("/api/blocs/{$bloc->id_bloc}/vaccins", [
            'id_vaccin' => $vaccin->id_vaccin,
        ])
            ->assertCreated();

        $this->assertDatabaseCount('bloc_vaccin', 1);

        // Retirer le vaccin
        $this->deleteJson(
            "/api/blocs/{$bloc->id_bloc}/vaccins/{$vaccin->id_vaccin}"
        )->assertNoContent();

        // Vérifier que l'association a disparu
        $this->assertDatabaseMissing('bloc_vaccin', [
            'id_bloc' => $bloc->id_bloc,
            'id_vaccin' => $vaccin->id_vaccin,
        ]);

        // Retirer une seconde fois : l'association n'existe plus
        $this->deleteJson(
            "/api/blocs/{$bloc->id_bloc}/vaccins/{$vaccin->id_vaccin}"
        )->assertNotFound();
    }

    public function test_crud_d_un_vaccin(): void
    {
        $this->connecterEnTantQue('GERANT');

        // Création
        $this->postJson('/api/vaccins', [
            'label_vaccin' => 'Gumboro',
            'prix_vaccin' => 2500,
        ])
            ->assertCreated()
            ->assertJsonPath('data.label_vaccin', 'Gumboro')
            ->assertJsonPath('data.prix_vaccin', 2500);

        $vaccin = \App\Models\Vaccins::where(
            'label_vaccin',
            'Gumboro'
        )->firstOrFail();

        // Vérification de l'unicité
        $this->postJson('/api/vaccins', [
            'label_vaccin' => 'Gumboro',
            'prix_vaccin' => 2500,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('label_vaccin');

        // Modification
        $this->putJson("/api/vaccins/{$vaccin->id_vaccin}", [
            'label_vaccin' => 'Gumboro',
            'prix_vaccin' => 3000,
        ])
            ->assertOk()
            ->assertJsonPath('data.prix_vaccin', 3000);

        // Suppression
        $this->deleteJson("/api/vaccins/{$vaccin->id_vaccin}")
            ->assertNoContent();

        $this->assertDatabaseMissing('vaccins', [
            'id_vaccin' => $vaccin->id_vaccin,
        ]);
    }
}
