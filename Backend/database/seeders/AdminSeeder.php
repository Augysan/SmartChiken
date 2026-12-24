<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Comptes de démonstration (mot de passe : password123) */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $comptes = [
            ['ADMIN',  'Admin',  'admin@smartchicken.cm',  '690000001', 'admin'],
            ['GERANT', 'Gerant', 'gerant@smartchicken.cm', '690000002', 'gerant'],
            ['CLIENT', 'Client', 'client@smartchicken.cm', '690000003', 'client'],
        ];

        foreach ($comptes as [$role, $nom, $email, $phone, $login]) {
            $user = User::updateOrCreate(
                ['email_user' => $email],
                [
                    'nom_user'      => $nom,
                    'prenom_user'   => 'Démo',
                    'phone_user'    => $phone,
                    'sexe'     => 'M',
                    'login_user'    => $login,
                    'password_user' => 'password123', // haché par le cast « hashed » du modèle
                    'statut_user'   => 'ACTIF',
                ]
            );
            $user->roles()->syncWithoutDetaching(Roles::where('label', $role)->pluck('id_role'));
        }
    }
}
