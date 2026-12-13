<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Departamento;
use App\Models\Empleado;
use App\Models\Permiso;
use App\Models\Planilla;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. KPIs Principales
        $totalUsuarios   = User::count();
        $totalRoles      = Role::count();
        $totalPermisos   = Permission::count();
        $personalActivo  = Empleado::where('estado', 'Activo')->count();
        $permisosPend    = Permiso::where('estado', 'Pendiente')->count();
        $asistenciasHoy  = Asistencia::whereDate('fecha', today())->count();

        // 2. Datos para Gráfico de Dona: Empleados activos por Departamento
        $departamentosData = Departamento::where('estado', true)
            ->withCount(['cargos as empleados_count' => function ($query) {
                $query->join('empleados', 'cargos.id', '=', 'empleados.cargo_id')
                      ->where('empleados.estado', '!=', 'Retirado');
            }])
            ->get();

        $labelsDeptos = $departamentosData->pluck('nombre');
        $valoresDeptos = $departamentosData->pluck('empleados_count');

        // 3. Datos para Gráfico de Barras: Últimas 6 Planillas generadas
        $ultimasPlanillas = Planilla::orderByDesc('anio')
            ->orderByDesc('mes')
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        $labelsPlanillas  = $ultimasPlanillas->map(fn($p) => $p->nombre_mes . ' ' . $p->anio);
        $ganadoPlanillas  = $ultimasPlanillas->map(fn($p) => (float) $p->total_ganado_general);
        $liquidoPlanillas = $ultimasPlanillas->map(fn($p) => (float) $p->total_liquido_general);

        // 4. Widgets Operativos
        $solicitudesRecientes = Permiso::with(['empleado.cargo'])
            ->where('estado', 'Pendiente')
            ->latest()
            ->take(5)
            ->get();

        $cumpleanosMes = Empleado::with('cargo')
            ->where('estado', '!=', 'Retirado')
            ->whereNotNull('fecha_nacimiento')
            ->whereMonth('fecha_nacimiento', now()->month)
            ->orderByRaw('DAY(fecha_nacimiento) ASC')
            ->get();

        return view('dashboard', compact(
            'totalUsuarios',
            'totalRoles',
            'totalPermisos',
            'personalActivo',
            'permisosPend',
            'asistenciasHoy',
            'labelsDeptos',
            'valoresDeptos',
            'labelsPlanillas',
            'ganadoPlanillas',
            'liquidoPlanillas',
            'solicitudesRecientes',
            'cumpleanosMes'
        ));
    }
}
