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
        Schema::create('security_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role_type', ['Administrador', 'Director', 'Estudiante']);
            $table->text('question_1');
            $table->string('answer_1');
            $table->text('question_2');
            $table->string('answer_2');
            $table->text('question_3');
            $table->string('answer_3');
            $table->timestamps();
            
            // Índice único para evitar duplicados por usuario
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_questions');
    }
};