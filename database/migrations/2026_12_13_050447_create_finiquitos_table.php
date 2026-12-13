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
        Schema::create('finiquitos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->restrictOnDelete();
            $table->date('fecha_retiro');
            $table->enum('motivo_retiro', ['Renuncia Voluntaria', 'Retiro Forzoso', 'Conclusión de Contrato']);
            $table->decimal('sueldo_promedio', 10, 2);
            $table->integer('anios_servicio')->default(0);
            $table->integer('meses_servicio')->default(0);
            $table->integer('dias_servicio')->default(0);
            $table->decimal('monto_indemnizacion', 10, 2)->default(0);
            $table->decimal('monto_desahucio', 10, 2)->default(0);
            $table->decimal('monto_aguinaldo', 10, 2)->default(0);
            $table->integer('dias_vacacion_pendiente')->default(0);
            $table->decimal('monto_vacacion', 10, 2)->default(0);
            $table->decimal('otros_ingresos', 10, 2)->default(0);
            $table->decimal('deducciones', 10, 2)->default(0);
            $table->decimal('total_liquido_finiquito', 12, 2);
            $table->enum('estado', ['Borrador', 'Pagado / Cerrado'])->default('Borrador');
            $table->foreignId('elaborado_por')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finiquitos');
    }
};
