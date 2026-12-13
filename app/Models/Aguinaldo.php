<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aguinaldo extends Model
{
    use HasFactory;

    protected $fillable = [
        'anio',
        'total_aguinaldo_general',
        'estado',
        'generado_por',
        'aprobado_por',
    ];

    protected function casts(): array
    {
        return [
            'total_aguinaldo_general' => 'decimal:2',
        ];
    }

    public function detalles()
    {
        return $this->hasMany(AguinaldoDetalle::class);
    }

    public function generador()
    {
        return $this->belongsTo(User::class, 'generado_por');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}
