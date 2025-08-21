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
        Schema::table('eventos', function (Blueprint $table) {
            // Renombrar columnas para que coincidan con el modelo
            $table->renameColumn('titulo', 'nombre');
            $table->renameColumn('creador_id', 'creado_por');
            $table->renameColumn('visible_para_todos', 'publico');
            
            // Agregar campo tipo si no existe
            if (!Schema::hasColumn('eventos', 'tipo')) {
                $table->string('tipo')->default('Otro')->after('semillero_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Revertir los cambios
            $table->renameColumn('nombre', 'titulo');
            $table->renameColumn('creado_por', 'creador_id');
            $table->renameColumn('publico', 'visible_para_todos');
            
            if (Schema::hasColumn('eventos', 'tipo')) {
                $table->dropColumn('tipo');
            }
        });
    }
};
