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
        Schema::create('planillas', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('mes'); // 1 a 12
            $table->unsignedSmallInteger('anio'); // Ej: 2026
            $table->decimal('smn_aplicado', 10, 2)->default(2500.00); // Salario Mínimo Nacional Bolivia
            $table->decimal('total_ganado_general', 12, 2)->default(0);
            $table->decimal('total_descuentos_general', 12, 2)->default(0);
            $table->decimal('total_liquido_general', 12, 2)->default(0);
            $table->enum('estado', ['Borrador', 'Aprobada'])->default('Borrador');
            $table->foreignId('generado_por')->constrained('users')->restrictOnDelete();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['mes', 'anio']); // Una planilla oficial por mes/año
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planillas');
    }
};
