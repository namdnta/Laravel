<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\Contactcontroller;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ============================================================================
// PUBLIC ROUTES - Website & Portfolio
// ============================================================================
Route::get('/', [Homecontroller::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');
Route::get('/kontak', [Contactcontroller::class, 'index'])->name('kontak');

// ============================================================================
// DATA MANAGEMENT ROUTES - Public Table Views
// ============================================================================
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/guardians', [GuardianController::class, 'index'])->name('guardians.index');

// ============================================================================
// RESOURCE ROUTES - Full CRUD Operations
// ============================================================================
Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('classrooms', ClassroomController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('guardians', GuardianController::class);

// ============================================================================
// ADMIN ROUTES - Administration Panel
// ============================================================================
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Dashboard CRUD routes
Route::get('/dashboard/students', [StudentController::class, 'dashboardIndex'])->name('dashboard.students.index');
Route::post('/dashboard/students', [StudentController::class, 'store'])->name('dashboard.students.store');
Route::put('/dashboard/students/{student}', [StudentController::class, 'update'])->name('dashboard.students.update');
Route::delete('/dashboard/students/{student}', [StudentController::class, 'destroy'])->name('dashboard.students.destroy');






