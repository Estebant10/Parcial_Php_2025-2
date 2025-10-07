<?php
// routes/web.php

use App\Http\Controllers\ProductController; 
use App\Http\Controllers\CategoryController; // <-- ¡NUEVA IMPORTACIÓN!
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'api'], function () {
    
    // Ruta /api/products
    Route::apiResource('products', ProductController::class);
    
    // Ruta para el método adicional
    Route::get('categories/active-with-products', [CategoryController::class, 'activeWithProducts']);
    
    // CRUD de Categorías
    Route::apiResource('categories', CategoryController::class);
});