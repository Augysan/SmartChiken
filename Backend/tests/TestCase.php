<?php

namespace Tests;

use App\Models\Blocs;
use App\Models\Produits;
use App\Models\Roles;
use App\Models\User;
use App\Models\Vaccins;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    // Crée les rôles ADMIN, GERANT et CLIENT pour les tests.
    protected $seeder = RolesSeeder::class;
    protected bool $seed = true;

    private static int $compteur = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Simule une nouvelle requête HTTP.
     * Utile notamment pour tester les vrais jetons.
     */
    protected function nouvelleRequete(): static
    {
        $this->app['auth']->forgetGuards();
        $this->app->forgetInstance('tymon.jwt');
        $this->app->forgetInstance('tymon.jwt.auth');

        return $this;
    }

    /**
     * Crée un utilisateur ayant le rôle donné.
     * Mot de passe : password123.
     */
    protected function creerUtilisateur(
        string $role = 'CLIENT',
        array $attributs = []
    ): User {
        $n = ++self::$compteur;

        $user = User::create(array_merge([
            'nom_user'     => "Test$n",
            'prenom_user'  => 'Utilisateur',
            'email_user'   => "test$n@smartchicken.cm",
            'phone_user'   => sprintf('6%08d', $n),
            'sexe'    => 'F',
            'login_user'   => "test$n",
            'password_user' => 'password123',
            'statut_user'  => 'ACTIF',
        ], $attributs));

        $user->roles()->attach(
            Roles::where('label', $role)->value('id_role')
        );

        return $user;
    }

    /**
     * Crée un utilisateur et le connecte avec Sanctum.
     */
    protected function connecterEnTantQue(string $role): User
    {
        $user = $this->creerUtilisateur($role);

        Sanctum::actingAs($user);

        return $user;
    }

    protected function creerBloc(?string $label = null): Blocs
    {
        return Blocs::create([
            'label_bloc' => $label ?? 'Bloc ' . (++self::$compteur),
        ]);
    }

    protected function creerVaccin(array $attributs = []): Vaccins
    {
        return Vaccins::create(array_merge([
            'label_vaccin' => 'Vaccin ' . (++self::$compteur),
            'prix_vaccin' => 1500,
        ], $attributs));
    }

    protected function creerProduit(array $attributs = []): Produits
    {
        return Produits::create(array_merge([
            'label_produit' => 'Produit ' . (++self::$compteur),
            'description_produit' => 'Produit de test',
            'prix_produit' => 2500,
            'quantite_produit' => 100,
            'type_produit' => 'POULE',
            'id_bloc' => $attributs['id_bloc']
                ?? $this->creerBloc()->id_bloc,
            'id_user' => $attributs['id_user']
                ?? $this->creerUtilisateur('GERANT')->id_user,
        ], $attributs));
    }

    
}
