<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Nombre;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nombre', [Nombre::class, 'index']);
Route::get('/pax', [Nombre::class, 'pax']);
Route::get('/historia', [Nombre::class, 'historia']);
