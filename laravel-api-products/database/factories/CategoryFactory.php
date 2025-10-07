<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            // name, description, sort_order, status (Req. 1.1)
            'name' => $this->faker->unique()->word() . ' Category',
            'description' => $this->faker->sentence(10),
            'sort_order' => $this->faker->numberBetween(1, 10),
            'status' => $this->faker->boolean(80), // 80% de chance de ser true
        ];
    }
}