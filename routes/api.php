<?php

use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\ProdukController;
use Illuminate\Support\Facades\Route;

Route::apiResource('kategoris', KategoriController::class);
Route::apiResource('produks', ProdukController::class);