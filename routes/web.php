<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\GrupController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\AlumneController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

/*====LLISTAT I ORDENACIÓ DE PROFESSORS====*/
Route::get('/professors', [ProfessorController::class, 'index'])->name('professor_index');
Route::get('/professors/sort', [ProfessorController::class, 'index'])->name('professor_sort');

/*====LLISTAT DE GRUPS====*/
Route::get('/grups', [GrupController::class, 'index'])->name('grup_index');

/*====LLISTAT DE MÒDULS I FILTRE====*/
Route::get('/moduls', [ModulController::class, 'index'])->name('modul_index');
Route::get('/moduls/filter', [ModulController::class, 'index'])->name('modul_filter');

/*====LLISTAT D'ALUMNES I CERCA====*/
Route::get('/alumnes', [AlumneController::class, 'index'])->name('alumne_index');
Route::get('/alumnes/cerca', [AlumneController::class, 'index'])->name('alumne_cerca');

Route::middleware(['auth', 'verified'])->group(function () {
    /*===CREACIÓ, EDICIÓ I ELIMINACIÓ DE PROFESSORS====*/
    Route::get('/professors/create', [ProfessorController::class, 'create'])->name('professor_create');
    Route::post('/professors/store', [ProfessorController::class, 'create'])->name('professor_store');
    Route::get('/professors/edit/{id}', [ProfessorController::class, 'edit'])->name('professor_edit');
    Route::post('/professors/update/{id}', [ProfessorController::class, 'edit'])->name('professor_update');
    Route::get('/professor/delete/{id}', [ProfessorController::class, 'delete'])->name('professor_delete');

    /*====CREACIÓ, EDICIÓ I ELIMINACIÓ DE GRUPS====*/
    Route::get('/grups/create', [GrupController::class, 'create'])->name('grup_create');
    Route::post('/grups/store', [GrupController::class, 'create'])->name('grup_store');
    Route::get('/grups/edit/{id}', [GrupController::class, 'edit'])->name('grup_edit');
    Route::post('/grups/update/{id}', [GrupController::class, 'edit'])->name('grup_update');
    Route::get('/grups/delete/{id}', [GrupController::class, 'delete'])->name('grup_delete');

    /*====CREACIÓ, EDICIÓ I ELIMINACIÓ DE MÒDULS====*/
    Route::get('/moduls/create', [ModulController::class, 'create'])->name('modul_create');
    Route::post('/moduls/store', [ModulController::class, 'create'])->name('modul_store');
    Route::get('/moduls/edit/{id}', [ModulController::class, 'edit'])->name('modul_edit');
    Route::post('/moduls/update/{id}', [ModulController::class, 'edit'])->name('modul_update');
    Route::get('/moduls/delete/{id}', [ModulController::class, 'delete'])->name('modul_delete');

    /*====CREACIÓ, EDICIÓ I ELIMINACIÓ DE MÒDULS====*/
    Route::get('/alumnes/create', [AlumneController::class, 'create'])->name('alumne_create');
    Route::post('/alumnes/store', [AlumneController::class, 'create'])->name('alumne_store');
    Route::get('/alumnes/edit/{id}', [AlumneController::class, 'edit'])->name('alumne_edit');
    Route::post('/alumnes/update/{id}', [AlumneController::class, 'edit'])->name('alumne_update');
    Route::get('/alumnes/delete/{id}', [AlumneController::class, 'delete'])->name('alumne_delete');
    Route::get('/alumnes/delcookie/{cookie}', [AlumneController::class, 'deleteCookie'])->name('alumne_del_cookie');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
