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
        Schema::create('planilla_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planilla_id')->constrained('planillas')->cascadeOnDelete();
            $table->foreignId('empleado_id')->constrained('empleados')->restrictOnDelete();
            $table->integer('dias_trabajados')->default(30);
            $table->decimal('haber_basico', 10, 2);
            $table->decimal('bono_antiguedad', 10, 2)->default(0);
            $table->decimal('otros_bonos', 10, 2)->default(0);
            $table->decimal('total_ganado', 10, 2);
            $table->decimal('aporte_gestora', 10, 2); // 12.71% Ley Bolivia
            $table->decimal('otros_descuentos', 10, 2)->default(0);
            $table->decimal('liquido_pagable', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planilla_detalles');
    }
};
