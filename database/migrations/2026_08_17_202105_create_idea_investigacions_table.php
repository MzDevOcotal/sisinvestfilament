<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idea_investigacions', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->text('objetivo_tentativo')->nullable();
            $table->foreignId('year_id')->constrained('years')->cascadeOnDelete();
            $table->timestamps();
        });

        // Tabla pivote para la relación muchos a muchos con autores/docentes
        Schema::create('autor_idea_investigacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idea_investigacion_id')->constrained('idea_investigacions')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('autors')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autor_idea_investigacion');
        Schema::dropIfExists('idea_investigacions');
    }
};
