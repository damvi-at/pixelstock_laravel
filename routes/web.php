<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/productes', [App\Http\Controllers\ProducteController::class, 'index'])->name('productes.index');
Route::get('/productes/plataforma/{platform}', [App\Http\Controllers\ProducteController::class, 'perPlataforma'])->name('productes.perPlataforma');
