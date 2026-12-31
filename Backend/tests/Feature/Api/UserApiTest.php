<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApiTest extends TestCase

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
    public function test_seul_l_admin_gere_les_comptes(): void
    {
        $this->connecterEnTantQue('GERANT');
        $this->getJson('/api/users')->assertForbidden();

        $this->connecterEnTantQue('ADMIN');
        $this->getJson('/api/users')->assertOk();
    }

    public function test_creation_d_un_gerant_mot_de_passe_hache(): void
    {
        $this->connecterEnTantQue('ADMIN');

        $this->postJson('/api/users', [
            'nom_user'      => 'Ngo',
            'email_user'    => 'ngo@smartchicken.cm',
            'phone_user'    => '699123456',
            'sexe'     => 'F',
            'login_user'    => 'ngo',
            'password_user' => 'MotDePasse1',
            'roles'         => ['GERANT'],
        ])
            ->assertCreated()
            ->assertJsonPath('data.roles.0', 'GERANT')
            ->assertJsonMissingPath('data.password_user');

        $mdp = \App\Models\User::where('login_user', 'ngo')->value('password_user');
        $this->assertNotSame('MotDePasse1', $mdp);        // jamais en clair
        $this->assertTrue(Hash::check('MotDePasse1', $mdp));
    }

    public function test_admin_ne_peut_pas_supprimer_son_propre_compte(): void
    {
        $admin = $this->connecterEnTantQue('ADMIN');

        $this->deleteJson('/api/users/' . $admin->id_user)
            ->assertStatus(409)
            ->assertJson([
                'message' => 'Vous ne pouvez pas supprimer votre propre compte.',
            ]);

        $this->assertDatabaseHas('user', [
            'id_user' => $admin->id_user,
        ]);
    }

    public function test_suspendre_un_utilisateur_supprime_ses_tokens_sanctum(): void
    {
        // Création d'un client avec un jeton Sanctum
        $client = $this->creerUtilisateur('CLIENT');
        $client->createToken('test-token');

        // Vérification initiale : le jeton existe
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $client->id_user,
            'tokenable_type' => \App\Models\User::class,
        ]);

        // Authentification de l'administrateur
        $this->connecterEnTantQue('ADMIN');

        // Suspension du compte
        /*dump([
            'sexe_user' => $client->sexe_user,
            'attributs' => $client->getAttributes(),
        ]);*/
        $this->putJson('/api/users/' . $client->id_user, [
            'nom_user'      => $client->nom_user,
            'email_user'    => $client->email_user,
            'phone_user'    => $client->phone_user,
            'sexe'     => $client->sexe,
            'login_user'    => $client->login_user,
            'statut_user'   => 'SUSPENDU',
        ])->assertOk();

        // Vérification : tous les jetons Sanctum du client ont disparu
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $client->id_user,
            'tokenable_type' => \App\Models\User::class,
        ]);
    }
}
