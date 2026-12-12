<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planilla extends Model
{
    use HasFactory;

    protected $fillable = [
        'mes',
        'anio',
        'smn_aplicado',
        'total_ganado_general',
        'total_descuentos_general',
        'total_liquido_general',
        'estado',
        'generado_por',
        'aprobado_por',
    ];

    protected function casts(): array
    {
        return [
            'smn_aplicado'             => 'decimal:2',
            'total_ganado_general'     => 'decimal:2',
            'total_descuentos_general' => 'decimal:2',
            'total_liquido_general'    => 'decimal:2',
        ];
    }

    public function detalles()
    {
        return $this->hasMany(PlanillaDetalle::class);
    }

    public function generador()
    {
        return $this->belongsTo(User::class, 'generado_por');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    public function getNombreMesAttribute(): string
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        return $meses[$this->mes] ?? '';
    }
}
