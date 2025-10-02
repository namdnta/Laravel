<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\Contactcontroller;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Models\Student;
use App\Models\Guardian;

Route::get('/', [Homecontroller::class, 'index'])->name('home');

Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');

Route::get('/kontak', [Contactcontroller::class, 'index'])->name('kontak');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/guardians', [GuardianController::class, 'index'])->name('guardians.index');

Route::resource('/students', StudentController::class);

Route::resource('/classrooms', ClassroomController::class);

Route::resource('/guardians', GuardianController::class);



