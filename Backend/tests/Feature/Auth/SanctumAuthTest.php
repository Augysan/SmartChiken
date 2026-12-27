<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanctumAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscription_cree_un_client_et_renvoie_un_jeton(): void
    {
        $reponse = $this->postJson('/api/auth/register', [
            'nom_user' => 'Mballa',
            'email_user' => 'mballa@exemple.cm',
            'phone_user' => '677000000',
            'sexe' => 'M',
            'login_user' => 'mballa',
            'password_user' => 'Secret2026',
            'password_user_confirmation' => 'Secret2026',
        ]);

        $reponse->assertCreated()
            ->assertJsonStructure([
                'token',
                'user' => ['id_user', 'email_user', 'roles']
            ])
            ->assertJsonPath('user.roles.0', 'CLIENT')
            ->assertJsonMissingPath('user.password_user');

        $this->assertDatabaseHas('user', [
            'email_user' => 'mballa@exemple.cm'
        ]);
    }

    public function test_inscription_refuse_un_email_deja_utilise(): void
    {
        $this->creerUtilisateur('CLIENT', [
            'email_user' => 'pris@exemple.cm'
        ]);

        $this->postJson('/api/auth/register', [
            'email_user' => 'pris@exemple.cm'
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email_user',
                'nom_user',
                'password_user'
            ]);
    }

    public function test_connexion_par_email_ou_par_login(): void
    {
        $user = $this->creerUtilisateur('GERANT');

        $this->postJson('/api/auth/login', [
            'identifiant' => $user->email_user,
            'password' => 'password123'
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'type', 'user']);

        $this->postJson('/api/auth/login', [
            'identifiant' => $user->login_user,
            'password' => 'password123'
        ])
            ->assertOk()
            ->assertJsonPath('user.roles.0', 'GERANT');
    }

    public function test_mauvais_mot_de_passe_renvoie_401(): void
    {
        $user = $this->creerUtilisateur();

        $this->postJson('/api/auth/login', [
            'identifiant' => $user->email_user,
            'password' => 'faux'
        ])
            ->assertUnauthorized()
            ->assertJson([
                'message' => 'Identifiant ou mot de passe incorrect.'
            ]);
    }

    public function test_un_compte_suspendu_ne_peut_pas_se_connecter(): void
    {
        $user = $this->creerUtilisateur('CLIENT', [
            'statut_user' => 'SUSPENDU'
        ]);

        $this->postJson('/api/auth/login', [
            'identifiant' => $user->email_user,
            'password' => 'password123'
        ])
            ->assertForbidden();
    }

    public function test_me_et_logout_avec_un_vrai_jeton(): void
    {
        $user = $this->creerUtilisateur();

        $jeton = $this->postJson('/api/auth/login', [
            'identifiant' => $user->email_user,
            'password' => 'password123',
        ])->json('token');

        $this->withToken($jeton)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email_user', $user->email_user);

        $this->withToken($jeton)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Vérifier que le jeton supprimé ne fonctionne plus.
        $this->nouvelleRequete();

        $this->withToken($jeton)
            ->getJson('/api/auth/me')
            ->assertUnauthorized();
    }

    public function test_route_protegee_sans_jeton_renvoie_401_en_json(): void
    {
        $this->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJson([
                'message' => 'Unauthenticated.'
            ]);
    }
}
