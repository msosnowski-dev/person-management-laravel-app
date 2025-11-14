<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OddzialFirmyController;
use App\Http\Controllers\OsobaController;

Route::redirect('/', '/osoby');

Route::get('osoby', [OsobaController::class, 'index'])->name('osoby.index');
Route::get('osoba', [OsobaController::class, 'create'])->name('osoba.create');
Route::post('osoba', [OsobaController::class, 'store'])->name('osoba.store');
Route::get('osoba/{osoba}/edit', [OsobaController::class, 'edit'])->name('osoba.edit');
Route::put('osoba/{osoba}', [OsobaController::class, 'update'])->name('osoba.update');
Route::delete('osoba/{osoba}', [OsobaController::class, 'destroy'])->name('osoba.destroy');

Route::get('/oddzialy/{firma_id}', [OddzialFirmyController::class, 'getByFirma']);
