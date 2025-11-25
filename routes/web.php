<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\Contactcontroller;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;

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

// Main Admin Dashboard
Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

// Admin Students Management
Route::prefix('dashboard/students')->name('dashboard.students.')->group(function () {
    Route::get('/', [StudentController::class, 'dashboardIndex'])->name('index');
    Route::get('/create', [StudentController::class, 'create'])->name('create');
    Route::post('/', [StudentController::class, 'store'])->name('store');
    Route::get('/{student}', [StudentController::class, 'show'])->name('show');
    Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
    Route::put('/{student}', [StudentController::class, 'update'])->name('update');
    Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
});

// Admin Teachers Management
Route::prefix('dashboard/teachers')->name('admin.teachers.')->group(function () {
    Route::get('/', [TeacherController::class, 'dashboardIndex'])->name('index');
    Route::get('/create', [TeacherController::class, 'create'])->name('create');
    Route::post('/', [TeacherController::class, 'store'])->name('store');
    Route::get('/{teacher}', [TeacherController::class, 'show'])->name('show');
    Route::get('/{teacher}/edit', [TeacherController::class, 'edit'])->name('edit');
    Route::put('/{teacher}', [TeacherController::class, 'update'])->name('update');
    Route::delete('/{teacher}', [TeacherController::class, 'destroy'])->name('destroy');
});

// Admin Classrooms Management
Route::prefix('dashboard/classrooms')->name('admin.classrooms.')->group(function () {
    Route::get('/', [ClassroomController::class, 'dashboardIndex'])->name('index');
    Route::get('/create', [ClassroomController::class, 'create'])->name('create');
    Route::post('/', [ClassroomController::class, 'store'])->name('store');
    Route::get('/{classroom}', [ClassroomController::class, 'show'])->name('show');
    Route::get('/{classroom}/edit', [ClassroomController::class, 'edit'])->name('edit');
    Route::put('/{classroom}', [ClassroomController::class, 'update'])->name('update');
    // Note: Delete route omitted as classrooms are referenced by students
});

// Admin Subjects Management
Route::prefix('dashboard/subjects')->name('admin.subjects.')->group(function () {
    Route::get('/', [SubjectController::class, 'dashboardIndex'])->name('index');
    Route::get('/create', [SubjectController::class, 'create'])->name('create');
    Route::post('/', [SubjectController::class, 'store'])->name('store');
    Route::get('/{subject}', [SubjectController::class, 'show'])->name('show');
    Route::get('/{subject}/edit', [SubjectController::class, 'edit'])->name('edit');
    Route::put('/{subject}', [SubjectController::class, 'update'])->name('update');
    // Note: Delete route omitted as subjects are referenced by teachers
});

// Admin Guardians Management
Route::prefix('dashboard/guardians')->name('admin.guardians.')->group(function () {
    Route::get('/', [GuardianController::class, 'dashboardIndex'])->name('index');
    Route::get('/create', [GuardianController::class, 'create'])->name('create');
    Route::post('/', [GuardianController::class, 'store'])->name('store');
    Route::get('/{guardian}', [GuardianController::class, 'show'])->name('show');
    Route::get('/{guardian}/edit', [GuardianController::class, 'edit'])->name('edit');
    Route::put('/{guardian}', [GuardianController::class, 'update'])->name('update');
    Route::delete('/{guardian}', [GuardianController::class, 'destroy'])->name('destroy');
});






