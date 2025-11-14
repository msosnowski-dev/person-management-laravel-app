<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OddzialFirmyController;
use App\Http\Controllers\OsobaController;

Route::redirect('/', '/osoby');

Route::resource('osoby', OsobaController::class);

Route::get('/oddzialy/{firma_id}', [OddzialFirmyController::class, 'getByFirma']);
