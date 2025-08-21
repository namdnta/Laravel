<?php

use App\Http\Controllers\ProfilController;

Route::get('/', [ProfilController::class, 'index'])->name('homepage');
Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');
Route::get('/kontak', [ProfilController::class, 'kontak'])->name('kontak');
