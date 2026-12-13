<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finiquito extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_id',
        'fecha_retiro',
        'motivo_retiro',
        'sueldo_promedio',
        'anios_servicio',
        'meses_servicio',
        'dias_servicio',
        'monto_indemnizacion',
        'monto_desahucio',
        'monto_aguinaldo',
        'dias_vacacion_pendiente',
        'monto_vacacion',
        'otros_ingresos',
        'deducciones',
        'total_liquido_finiquito',
        'estado',
        'elaborado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_retiro'            => 'date',
            'sueldo_promedio'         => 'decimal:2',
            'monto_indemnizacion'     => 'decimal:2',
            'monto_desahucio'         => 'decimal:2',
            'monto_aguinaldo'         => 'decimal:2',
            'monto_vacacion'          => 'decimal:2',
            'otros_ingresos'          => 'decimal:2',
            'deducciones'             => 'decimal:2',
            'total_liquido_finiquito' => 'decimal:2',
        ];
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function elaborador()
    {
        return $this->belongsTo(User::class, 'elaborado_por');
    }
}
