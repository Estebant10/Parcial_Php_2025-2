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
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Llave primaria autoincremental
            
            // Requisitos: 4 campos de tipos diferentes
            $table->string('name', 100)->unique(); // Tipo: string (varchar)
            $table->text('description')->nullable(); // Tipo: text
            $table->integer('sort_order')->default(0); // Tipo: integer
            $table->boolean('status')->default(true); // Requisito: tipo boolean
            
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
