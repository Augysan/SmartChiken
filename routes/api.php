<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VaccinController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\User_roleController;
use App\Http\Controllers\Api\User_commandeController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\Role_permissionController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\BlocController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::apiResource('user', UserController::class);
//Route::apiResource('vaccin', VaccinController::class);
//Route::apiResource('user_role', User_roleController::class);
//Route::delete('$vaccin', VaccinController::class);
Route::get('users', [UserController::class, 'index']);
Route::post('users', [UserController::class, 'store']);
Route::get('users/{id_user}', [UserController::class, 'show']);
Route::put('users/{id_user}', [UserController::class, 'update']);
Route::delete('users/{id_user}', [UserController::class, 'destroy']);
Route::get('vaccin', [VaccinController::class, 'index']);
Route::post('vaccin', [VaccinController::class, 'store']);
Route::get('vaccin/{id_vaccin}', [VaccinController::class, 'show']);
Route::put('vaccin/{id_vaccin}', [VaccinController::class, 'update']);
Route::delete('vaccin/{id_vaccin}', [VaccinController::class, 'destroy']);
