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
        Schema::create('aguinaldo_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aguinaldo_id')->constrained('aguinaldos')->cascadeOnDelete();
            $table->foreignId('empleado_id')->constrained('empleados')->restrictOnDelete();
            $table->decimal('promedio_3_meses', 10, 2);
            $table->integer('meses_trabajados')->default(12);
            $table->integer('dias_trabajados')->default(0);
            $table->decimal('liquido_aguinaldo', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aguinaldo_detalles');
    }
};
