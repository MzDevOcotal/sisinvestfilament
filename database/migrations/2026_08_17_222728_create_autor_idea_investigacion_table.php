<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autor_idea_investigacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idea_investigacion_id')
                ->constrained('idea_investigacions')
                ->cascadeOnDelete();
            $table->foreignId('autor_id')
                ->constrained('autors') // Tu tabla real en SQLite
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autor_idea_investigacion');
    }
};