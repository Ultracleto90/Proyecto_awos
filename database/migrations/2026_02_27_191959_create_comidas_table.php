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
        // Forzamos el nombre de la tabla a 'tb_comidas'
        Schema::create('tb_comidas', function (Blueprint $table) {
            // Llave primaria personalizada
            $table->id('id_comida'); 
            
            // Relación con llave foránea personalizada
            $table->foreignId('id_tipo_comida')->constrained('tb_tipo_comidas', 'id_tipo_comida')->onDelete('cascade');
            
            $table->string('nombre_comida', 100);
            $table->decimal('costo', 8, 2);
            $table->text('detalle_comida')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comidas');
    }
};
