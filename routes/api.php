<?php
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProdukApiController;

Route::get('/produk', [ProdukApiController::class, 'index']);
Route::get('/produk/{produk}', [ProdukApiController::class, 'show']);
