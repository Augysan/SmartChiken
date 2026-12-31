<?php

namespace Database\Seeders;

use App\Models\Permissions;
use App\Models\Roles;
use Illuminate\Database\Seeder;



class RolesSeeder extends Seeder
{
    /** Rôle => permissions accordées */
    private const MATRICE = [
        'ADMIN'  => ['gerer_utilisateurs', 'gerer_ferme', 'gerer_produits', 'gerer_commandes', 'commander'],
        'GERANT' => ['gerer_ferme', 'gerer_produits', 'gerer_commandes', 'commander'],
        'CLIENT' => ['commander'],
    ];

    public function run(): void
    {
        foreach (self::MATRICE as $libelleRole => $permissions) {
            $role = Roles::firstOrCreate(['label' => $libelleRole]);

            $ids = collect($permissions)
                ->map(fn ($p) => Permissions::firstOrCreate(['label_permission' => $p])->id_permission);

            $role->permissions()->sync($ids);
        }

        
    }
}