<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JelajahController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\DaftarController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/jelajah', [JelajahController::class, 'index'])->name('jelajah');
Route::get('/profil', [ProfilController::class, 'index']);
Route::get('/daftar', [DaftarController::class, 'create'])->name('daftar.create');
Route::resource('campaigns', DaftarController::class);

