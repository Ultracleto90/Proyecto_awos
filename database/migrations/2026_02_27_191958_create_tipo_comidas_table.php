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
        // Forzamos el nombre de la tabla a 'tb_tipo_comidas'
        Schema::create('tb_tipo_comidas', function (Blueprint $table) {
            // Llave primaria personalizada
            $table->id('id_tipo_comida'); 
            // Campo enum con las opciones estrictas
            $table->enum('nombre_categoria', ['Bebidas', 'Postres', 'Platillos Fuertes', 'Entradas', 'Sopas']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_comidas');
    }
};
