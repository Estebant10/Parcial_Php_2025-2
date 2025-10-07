<?php

namespace Database\Seeders;

use App\Models\Category; // <-- ¡Importar!
use App\Models\Product;  // <-- ¡Importar!
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear Categorías (10) PRIMERO
        Category::factory(10)->create(); 

        // Crear Productos (20)
        Product::factory(20)->create(); 
    }
}