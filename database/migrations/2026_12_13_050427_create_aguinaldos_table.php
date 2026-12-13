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
        Schema::create('aguinaldos', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('anio')->unique(); // Ej: 2026
            $table->decimal('total_aguinaldo_general', 12, 2)->default(0);
            $table->enum('estado', ['Borrador', 'Aprobado'])->default('Borrador');
            $table->foreignId('generado_por')->constrained('users')->restrictOnDelete();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aguinaldos');
    }
};
