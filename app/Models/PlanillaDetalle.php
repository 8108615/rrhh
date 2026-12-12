<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanillaDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'planilla_id',
        'empleado_id',
        'dias_trabajados',
        'haber_basico',
        'bono_antiguedad',
        'otros_bonos',
        'total_ganado',
        'aporte_gestora',
        'otros_descuentos',
        'liquido_pagable',
    ];

    protected function casts(): array
    {
        return [
            'haber_basico'     => 'decimal:2',
            'bono_antiguedad'  => 'decimal:2',
            'otros_bonos'      => 'decimal:2',
            'total_ganado'     => 'decimal:2',
            'aporte_gestora'   => 'decimal:2',
            'otros_descuentos' => 'decimal:2',
            'liquido_pagable'  => 'decimal:2',
        ];
    }

    public function planilla()
    {
        return $this->belongsTo(Planilla::class);
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
