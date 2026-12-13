<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AguinaldoDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'aguinaldo_id',
        'empleado_id',
        'promedio_3_meses',
        'meses_trabajados',
        'dias_trabajados',
        'liquido_aguinaldo',
    ];

    protected function casts(): array
    {
        return [
            'promedio_3_meses'  => 'decimal:2',
            'liquido_aguinaldo' => 'decimal:2',
        ];
    }

    public function aguinaldo()
    {
        return $this->belongsTo(Aguinaldo::class);
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
