<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest; 
use App\Http\Requests\UpdateProductRequest; 
use Illuminate\Http\Response;

class ProductController extends Controller
{
    // index: Listar todos
    public function index()
    {
        return response()->json(Product::all());
    }

    // store: Crear nuevo
    public function store(StoreProductRequest $request) 
    {
        $product = Product::create($request->validated());
        return response()->json($product, Response::HTTP_CREATED); // 201 Created
    }

    // show: Mostrar uno
    public function show(Product $product)
    {
        // Requisito 6.1: Usar Eager Loading para incluir la categoría
        $product->load('category'); // Carga la relación 'category' en el objeto

        // La respuesta JSON ahora incluirá un campo 'category'
        return response()->json($product); 
    }

    // update: Actualizar
    public function update(UpdateProductRequest $request, Product $product) 
    {
        $product->update($request->validated());
        return response()->json($product);
    }

    // destroy: Eliminar
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204 No Content
    }
}