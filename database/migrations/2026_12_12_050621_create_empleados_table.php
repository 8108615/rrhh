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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique(); // Ej: EMP-0001
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('sucursal_id')->constrained('sucursals')->restrictOnDelete();
            $table->foreignId('cargo_id')->constrained('cargos')->restrictOnDelete();

            // Datos Personales
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('ci', 20)->unique();
            $table->string('expedido', 5)->default('SC'); // SC, LP, CB, OR, PT, TJ, CH, BN, PD
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['Masculino', 'Femenino', 'Otro'])->default('Masculino');
            $table->string('estado_civil', 30)->nullable();
            $table->string('telefono', 25)->nullable();
            $table->string('email_personal')->nullable();
            $table->string('direccion')->nullable();
            $table->string('foto')->nullable();

            // Contacto de Emergencia
            $table->string('contacto_emergencia_nombre')->nullable();
            $table->string('contacto_emergencia_telefono', 25)->nullable();

            // Datos Laborales y Seguridad Social Bolivia
            $table->date('fecha_ingreso');
            $table->enum('tipo_contrato', ['Indefinido', 'Plazo Fijo', 'Consultor', 'Pasantía'])->default('Indefinido');
            $table->decimal('haber_basico', 10, 2);
            $table->string('nua_cua', 30)->nullable(); // Gestora Pública de la Seguridad Social
            $table->string('matricula_cns', 30)->nullable(); // Caja Nacional de Salud
            $table->string('banco')->nullable();
            $table->string('numero_cuenta', 40)->nullable();

            $table->enum('estado', ['Activo', 'Vacaciones', 'Baja Médica', 'Retirado'])->default('Activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
