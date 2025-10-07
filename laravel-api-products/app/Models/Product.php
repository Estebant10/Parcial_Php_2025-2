<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    // 1. Sobreescribe la clave primaria a id_product
    protected $primaryKey = 'id_product';

    // 2. Define los campos que se pueden asignar masivamente ($fillable)
    protected $fillable = [
        'product_name',
        'product_description',
        'product_price',
        'product_stock',
        'product_status',
        'category_id', // Llave foránea
        'barcode'      // Nueva columna
    ];

    protected $casts = [
        'product_price' => 'double',
        'product_stock' => 'integer',
        'product_status' => 'boolean',
    ];

    // Relación N:1 (Un Producto pertenece a UNA Categoría)
    public function category(): BelongsTo
    {
        // El producto pertenece a Category (usando la llave 'category_id')
        return $this->belongsTo(Category::class, 'category_id');
    }
}