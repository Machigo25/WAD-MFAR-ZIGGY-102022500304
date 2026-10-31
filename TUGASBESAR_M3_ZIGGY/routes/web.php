<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('alamat.index'));
Route::post('/profil', [PelangganController::class, 'simpan'])->name('profil.simpan');
Route::resource('alamat', AlamatController::class)->except(['create', 'show']);
