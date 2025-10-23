<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('piezas_destacadas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');               // Título de la pieza
            $table->string('imagen');               // Ruta de la imagen en storage
            $table->text('descripcion')->nullable(); // Descripción opcional
            $table->decimal('precio', 8, 2)->nullable(); // Precio opcional
            $table->timestamps();                   // created_at y updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('piezas_destacadas');
    }
};
