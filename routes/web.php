<?php
use App\Http\Controllers\Api\usercontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/role', function () {
    return view('index');
});