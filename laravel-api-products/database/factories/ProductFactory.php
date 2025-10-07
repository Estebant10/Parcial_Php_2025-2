<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category; // <-- ¡Importar!
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // Obtiene TODOS los IDs de categorías existentes.
        $categoryIds = Category::pluck('id')->all();
        
        return [
            'product_name' => $this->faker->words(3, true),
            'product_description' => $this->faker->paragraph(2),
            'product_price' => $this->faker->randomFloat(2, 100, 1000),
            'product_stock' => $this->faker->numberBetween(0, 100),
            'product_status' => $this->faker->boolean(),
            
            //Nuevos campos
            'category_id' => $this->faker->randomElement($categoryIds), // Asigna un ID válido
            'barcode' => $this->faker->unique()->numerify('##########'), // 10 dígitos únicos
        ];
    }
}