<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SoalController;

Route::get('/', [SoalController::class, 'index']);