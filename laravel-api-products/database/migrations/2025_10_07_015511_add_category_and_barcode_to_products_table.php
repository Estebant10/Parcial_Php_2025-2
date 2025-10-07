<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
                    
            // 4.1.1: Agregar la llave foránea 'category_id' (NO NULL)
            $table->foreignId('category_id') 
                  ->constrained('categories') // La restringe a la tabla 'categories'
                  ->after('id_product'); 

            // 4.1.2: Agregar la columna 'barcode' (string, unique, NO NULL)
            $table->string('barcode', 50)->unique()->after('product_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->dropColumn('barcode');
        });
    }
};
