<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Roles;
use App\Models\Blocs;
use App\Models\Vaccins;
use App\Models\Produits;
use App\Models\Commandes;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Arr;
use Illuminate\Support\Benchmark;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ChargeSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PAQUET = 500;

    public function run(): void
    {
        // Configuration des volumes
        $clients = (int) env('CHARGE_CLIENTS', 2000);
        $produits = (int) env('CHARGE_PRODUITS', 50001);
        $commandes = (int) env('CHARGE_COMMANDES', 5000);

        // Désactivation du journal des requêtes pour économiser la mémoire
        DB::disableQueryLog();

        // Étape 1 : création des utilisateurs
        $this->etape(
            "$clients clients + 20 gérants",
            function () use ($clients) {
                $this->creerUtilisateurs($clients, 'CLIENT');
                $this->creerUtilisateurs(20, 'GERANT');
            }
        );

        // Étape 2 : création de la ferme
        $this->etape(
            '40 blocs, 25 vaccins et associations',
            fn() => $this->creerFerme()
        );

        // Étape 3 : création des produits
        $this->etape(
            "$produits produits",
            fn() => $this->creerProduits($produits)
        );

        // Étape 4 : création des commandes et de leurs lignes
        $this->etape(
            "$commandes commandes et leurs lignes",
            fn() => $this->creerCommandes($commandes)
        );

        $this->command->newLine();

        $this->command->table(
            ['Table', 'Nombre d’enregistrements'],
            [
                ['Utilisateurs', DB::table('user')->count()],
                ['Blocs', DB::table('blocs')->count()],
                ['Vaccins', DB::table('vaccins')->count()],
                ['Produits', DB::table('produits')->count()],
                ['Commandes', DB::table('commandes')->count()],
                ['Lignes de commande', DB::table('ligne_commande')->count()],
            ]
        );
    }

    private function etape(string $libelle, callable $travail): void
    {
        $ms = Benchmark::measure(
            fn() => DB::transaction($travail)
        );

        $this->command->info(
            sprintf('%-40s %8.0f ms', $libelle, $ms)
        );
    }

    /* private function paquets(int $nombre): array
    {
        return array_fill(0, (int) ceil($nombre / self::PAQUET), self::PAQUET);
    }
*/
    private function paquets(int $nombre): array
    {
        $paquets = [];

        while ($nombre > 0) {
            $taille = min($nombre, self::PAQUET);
            $paquets[] = $taille;
            $nombre -= $taille;
        }

        return $paquets;
    }

    private function creerUtilisateurs(int $nombre, string $role): void
    {
        $maintenant = now()->toDateTimeString();

        $n = (int) DB::table('user')->max('id_user');
        $idDepart = $n;

        $prefixe = strtolower($role);
        $idRole = Roles::where('label', $role)->value('id_role');

        if ($idRole === null) {
            throw new RuntimeException("Le rôle {$role} n'existe pas.");
        }

        foreach ($this->paquets($nombre) as $taille) {
            $lignes = User::factory()
                ->count($taille)
                ->state(function () use (&$n, $prefixe) {

                    $n++;

                    return [

                        'login_user' => "$prefixe$n",
                        'email_user' => "$prefixe$n@charge.smartchicken.cm",
                        'phone_user' => '2376' . str_pad((string) $n, 8, '0', STR_PAD_LEFT),
                    ];
                })
                ->make()
                ->map(fn(User $user) => $user->getAttributes() + [
                    'created_at' => $maintenant,
                    'updated_at' => $maintenant,
                ])
                ->all();
            DB::table('user')->insert($lignes);
        }
        DB::table('role_user')->insertUsing(
            ['id_user', 'id_role', 'created_at', 'updated_at'],
            DB::table('user')
                ->where('id_user', '>', $idDepart)
                ->select('id_user')
                ->selectRaw('? as id_role', [$idRole])
                ->selectRaw('? as created_at, ? as updated_at', [
                    $maintenant,
                    $maintenant,
                ])
        );
    }

    private function creerFerme(): void
    {
        $blocs = Blocs::factory()
            ->count(40)
            ->create()
            ->pluck('id_bloc');

        $vaccins = Vaccins::factory()
            ->count(25)
            ->create()
            ->pluck('id_vaccin');

        // $maintenant = now();

        $associations = [];

        foreach ($blocs as $idBloc) {
            foreach (Arr::random($vaccins->all(), 2) as $idVaccin) {
                $associations[] = [
                    'id_bloc' => $idBloc,
                    'id_vaccin' => $idVaccin,
                ];
            }
        }

        foreach (array_chunk($associations, self::PAQUET) as $paquet) {
            DB::table('bloc_vaccin')->insert($paquet);
        }
    }

    private function creerProduits(int $nombre): void
    {
        $idsBlocs = Blocs::pluck('id_bloc')->all();

        $idsGerants = DB::table('role_user')
            ->join('roles', 'role_user.id_role', '=', 'roles.id_role')
            ->where('roles.label', 'GERANT')
            ->pluck('role_user.id_user')
            ->all();

        $maintenant = now();

        foreach ($this->paquets($nombre) as $taille) {
            $lignes = Produits::factory()
                ->count($taille)
                ->make();

            $lignes =  $lignes->map(function (Produits $produit) use ($idsBlocs, $idsGerants) {
                return array_merge($produit->getAttributes(), [
                    'id_bloc' => Arr::random($idsBlocs),
                    'id_user' => Arr::random($idsGerants),
                ]);
            })
                ->map(fn(array $ligne) => $ligne + [
                    'created_at' => $maintenant,
                    'updated_at' => $maintenant,
                ])
                ->all();
            DB::table('produits')->insert($lignes);
        }
    }
    private function creerCommandes(int $nombre): void
    {
        $idsClients = DB::table('role_user')
            ->join('roles', 'role_user.id_role', '=', 'roles.id_role')
            ->where('roles.label', 'CLIENT')
            ->pluck('role_user.id_user')
            ->all();

        $prix = Produits::pluck('prix_produit', 'id_produit')->all();

        $maintenant = now();
        $statuts = ['EN_COURS', 'LIVREE', 'ANNULEE'];

        $id = (int) DB::table('commandes')->max('id_commande');

        foreach ($this->paquets($nombre) as $taille) {
            $commandes = [];
            $lignes = [];


            for ($i = 0; $i < $taille; $i++) {
                $id++;
                $total = 0;

                foreach ((array) array_rand($prix, rand(1, 4)) as $idProduit) {
                    $quantite = rand(1, 10);
                    $prixUnitaire = $prix[$idProduit];

                    $total += $quantite * $prixUnitaire;

                    $lignes[] = [
                        'id_commande' => $id,
                        'id_produit' => $idProduit,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prixUnitaire,
                        'created_at' => $maintenant,
                        'updated_at' => $maintenant,
                    ];
                }

                $commandes[] = [
                    'id_commande' => $id,
                    'date_commande' => $maintenant->copy()
                        ->subDays(rand(0, 365))
                        ->toDateTimeString(),
                    'statut_commande' => Arr::random($statuts),
                    'total_commande' => (int) $total,
                    'id_user' => Arr::random($idsClients),
                    'created_at' => $maintenant,
                    'updated_at' => $maintenant,
                ];
            }
            DB::table('commandes')->insert($commandes);
            DB::table('ligne_commande')->insert($lignes);
        }
    }
}
