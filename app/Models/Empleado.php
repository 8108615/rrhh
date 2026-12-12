<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'user_id',
        'sucursal_id',
        'cargo_id',
        'nombres',
        'apellidos',
        'ci',
        'expedido',
        'fecha_nacimiento',
        'genero',
        'estado_civil',
        'telefono',
        'email_personal',
        'direccion',
        'foto',
        'contacto_emergencia_nombre',
        'contacto_emergencia_telefono',
        'fecha_ingreso',
        'tipo_contrato',
        'haber_basico',
        'nua_cua',
        'matricula_cns',
        'banco',
        'numero_cuenta',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_ingreso'    => 'date',
            'haber_basico'     => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('storage/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }

        if ($this->user && $this->user->avatar) {
            return $this->user->avatar_url;
        }

        $nombre = urlencode($this->nombre_completo);
        return "https://ui-avatars.com/api/?name={$nombre}&background=10b981&color=fff&bold=true";
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function permisos()
    {
        return $this->hasMany(Permiso::class);
    }

    /**
     * Años cumplidos de servicio desde fecha_ingreso.
     */
    public function getAniosAntiguedadAttribute(): int
    {
        return (int) $this->fecha_ingreso->diffInYears(now());
    }

    /**
     * Escala de vacaciones según Art. 44 Ley General del Trabajo (Bolivia).
     */
    public function getDiasVacacionAnualAttribute(): int
    {
        $anios = $this->anios_antiguedad;
        if ($anios >= 10) return 30;
        if ($anios >= 5) return 20;
        if ($anios >= 1) return 15;
        return 0;
    }
}
