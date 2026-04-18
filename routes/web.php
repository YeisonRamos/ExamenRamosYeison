<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//RUTAS PARA PELICULAS
Route::get('/admin/peliculas', [App\Http\Controllers\PeliculaController::class, 'index'])->name('admin.peliculas.index')->middleware('auth');
Route::get('/admin/peliculas/create', [App\Http\Controllers\PeliculaController::class, 'create'])->name('admin.peliculas.create')->middleware('auth');
Route::post('/admin/peliculas/create', [App\Http\Controllers\PeliculaController::class, 'store'])->name('admin.peliculas.store')->middleware('auth');
Route::get('/admin/peliculas/{id}/edit', [App\Http\Controllers\PeliculaController::class, 'edit'])->name('admin.peliculas.edit')->middleware('auth');
Route::put('/admin/peliculas/{id}', [App\Http\Controllers\PeliculaController::class, 'update'])->name('admin.peliculas.update')->middleware('auth');
Route::delete('/admin/peliculas/{id}', [App\Http\Controllers\PeliculaController::class, 'destroy'])->name('admin.peliculas.destroy')->middleware('auth');

