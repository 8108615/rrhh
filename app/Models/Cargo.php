<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    use HasFactory;

    protected $fillable = [
        'departamento_id',
        'nombre',
        'salario_base_referencial',
        'descripcion',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'salario_base_referencial' => 'decimal:2',
            'estado' => 'boolean',
        ];
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }
}
