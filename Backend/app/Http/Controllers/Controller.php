<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Récupère l'utilisateur authentifié
     * par Sanctum ou JWT.
     */
    protected function utilisateurCourant(Request $request): User
    {
        return $request->user();
    }
}
