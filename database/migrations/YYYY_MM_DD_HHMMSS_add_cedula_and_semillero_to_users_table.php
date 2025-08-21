<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Verificar si las columnas no existen antes de agregarlas
            if (!Schema::hasColumn('users', 'cedula')) {
                $table->string('cedula')->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'semillero_id')) {
                $table->unsignedBigInteger('semillero_id')->nullable()->after('role_id');
                
                // Agregar clave foránea para semillero
                $table->foreign('semillero_id')->references('id')->on('semilleros')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'semillero_id')) {
                $table->dropForeign(['semillero_id']);
                $table->dropColumn('semillero_id');
            }
            if (Schema::hasColumn('users', 'cedula')) {
                $table->dropColumn('cedula');
            }
        });
    }
};