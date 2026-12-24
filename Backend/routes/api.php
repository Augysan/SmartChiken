<?php

use App\Http\Controllers\BlocsController;
use App\Http\Controllers\CommandesController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VaccinsController;
use Illuminate\Support\Facades\Route;

// Partie 1 : toutes les routes sont ouvertes. La Partie 2 les protège.
Route::apiResource('produits', ProduitsController::class);

Route::apiResource('blocs', BlocsController::class);
Route::post('blocs/{bloc}/vaccins', [BlocsController::class, 'ajouterVaccin']);
Route::delete('blocs/{bloc}/vaccins/{vaccin}', [BlocsController::class, 'retirerVaccin']);

Route::apiResource('vaccins', VaccinsController::class);

Route::apiResource('commandes', CommandesController::class)->only(['index', 'show', 'store']);
Route::patch('commandes/{commande}/statut', [CommandesController::class, 'changerStatut']);

Route::apiResource('users', UserController::class);

// Route::post('/user', [UserController::class, 'store']);
// Route::get('/user/{id}', [UserController::class, 'show']);
// Route::put('/user/{id}', [UserController::class, 'update']);
// Route::patch('/user/{id}', [UserController::class, 'update']);
// Route::delete('/user/{id}', [UserController::class, 'destroy']);
