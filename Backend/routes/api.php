<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\BlocsController;
use App\Http\Controllers\CommandesController;
use App\Http\Controllers\Api\JwtAuthController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VaccinsController;
use Illuminate\Support\Facades\Route;


// ---------- 1. Authentification Sanctum ----------

Route::prefix('auth')->group(function () {

    Route::post('register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');

    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);

    });
});


// ---------- 2. Authentification JWT ----------

Route::prefix('jwt')->group(function () {

    Route::post('login', [JwtAuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('refresh', [JwtAuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {

        Route::get('me', [JwtAuthController::class, 'me']);
        Route::post('logout', [JwtAuthController::class, 'logout']);

    });
});


// ---------- 3. Lecture publique : catalogue ----------

Route::apiResource('produits', ProduitsController::class)
    ->only(['index', 'show']);


// ---------- 4. Routes protégées : Sanctum OU JWT ----------

Route::middleware('auth:sanctum,api')->group(function () {

    // Tout utilisateur connecté : ses commandes
    Route::apiResource('commandes', CommandesController::class)
        ->only(['index', 'show', 'store']);


    // Gestion de la ferme
    Route::middleware('role:ADMIN,GERANT')->group(function () {

        Route::apiResource('produits', ProduitsController::class)
            ->except(['index', 'show']);

        Route::apiResource('blocs', BlocsController::class);

        Route::post('blocs/{bloc}/vaccins', [
            BlocsController::class,
            'ajouterVaccin'
        ]);

        Route::delete('blocs/{bloc}/vaccins/{vaccin}', [
            BlocsController::class,
            'retirerVaccin'
        ]);

        Route::apiResource('vaccins', VaccinsController::class);

        Route::patch('commandes/{commande}/statut', [
            CommandesController::class,
            'changerStatut'
        ]);
    });


    // Administration des comptes
    Route::apiResource('users', UserController::class)
        ->middleware('role:ADMIN');

});
