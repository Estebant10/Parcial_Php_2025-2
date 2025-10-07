<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    // index: Listar todas
    public function index()
    {
        return response()->json(Category::all());
    }

    // store: Crear nueva categoría (Req. 2.1 usando validación Req. 3.1)
    public function store(StoreCategoryRequest $request) 
    {
        $category = Category::create($request->validated());
        return response()->json($category, Response::HTTP_CREATED); 
    }

    // show: Mostrar una
    public function show(Category $category)
    {
        return response()->json($category);
    }

    // update: Actualizar una
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return response()->json($category);
    }

    // destroy: Eliminar
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); 
    }
    
    // Requisito 8: Método Adicional
    // activeWithProducts: Listar activas e incluir productos
    public function activeWithProducts()
    {
        $categories = Category::with('products') // Incluir la relación 'products' (Eager Loading)
                              ->where('status', true) // Solo donde status es true
                              ->get();

        return response()->json($categories);
    }
}