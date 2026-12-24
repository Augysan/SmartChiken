<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

abstract class Controller
{
    /** L'utilisateur connecté (garde Sanctum ou JWT, selon le jeton reçu). */
    protected function utilisateurCourant(Request $request): User
    {
        // PROVISOIRE (Partie 1) : sans authentification, on agit au nom du compte n°1 (ADMIN).
        // Partie 2 : on gardera seulement « return $request->user(); »
        return $request->user() ?? User::findOrFail(1);
    }
}