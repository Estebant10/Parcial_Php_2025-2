<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'sort_order', 'status'];

    // Relación 1:N (Una Categoría tiene muchos Productos)
    public function products(): HasMany
    {
        return $this->hasMany(Product::class); 
    }
}