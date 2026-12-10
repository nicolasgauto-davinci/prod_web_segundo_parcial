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
        Schema::create('perfil_seccion', function (Blueprint $table) {
            $table->foreignId('perfil_id')->constrained('perfiles');
            $table->foreignId('seccion_id')->constrained('secciones');
            $table->primary(['perfil_id', 'seccion_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_seccion');
    }
};
