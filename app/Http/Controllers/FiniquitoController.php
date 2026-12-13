<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Finiquito;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FiniquitoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $finiquitos = Finiquito::with(['empleado.cargo', 'elaborador'])
            ->when($search, function ($query, $search) {
                $query->whereHas('empleado', function ($q) use ($search) {
                    $q->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%")
                      ->orWhere('ci', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $empleadosActivos = Empleado::where('estado', '!=', 'Retirado')->orderBy('apellidos')->get();

        return view('admin.finiquitos.index', compact('finiquitos', 'empleadosActivos', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id'             => ['required', 'exists:empleados,id'],
            'fecha_retiro'            => ['required', 'date'],
            'motivo_retiro'           => ['required', 'in:Renuncia Voluntaria,Retiro Forzoso,Conclusión de Contrato'],
            'sueldo_promedio'         => ['required', 'numeric', 'min:0'],
            'dias_vacacion_pendiente' => ['required', 'integer', 'min:0', 'max:90'],
            'otros_ingresos'          => ['nullable', 'numeric', 'min:0'],
            'deducciones'             => ['nullable', 'numeric', 'min:0'],
        ]);

        $empleado = Empleado::findOrFail($validated['empleado_id']);
        $ingreso = $empleado->fecha_ingreso;
        $retiro = Carbon::parse($validated['fecha_retiro']);

        // Cálculo exacto de años, meses y días de servicio
        $diff = $ingreso->diff($retiro);
        $anios = $diff->y;
        $meses = $diff->m;
        $dias = $diff->d;

        $promedio = (float) $validated['sueldo_promedio'];

        // 1. Indemnización por tiempo de servicios (en Bolivia aplica desde los 90 días continuos)
        $totalDiasServicio = (int) $ingreso->diffInDays($retiro);
        $indemnizacion = $totalDiasServicio >= 90
            ? round(($promedio * $anios) + (($promedio / 12) * $meses) + (($promedio / 360) * $dias), 2)
            : 0;

        // 2. Desahucio (3 sueldos solo por Retiro Forzoso)
        $desahucio = $validated['motivo_retiro'] === 'Retiro Forzoso'
            ? round($promedio * 3, 2)
            : 0;

        // 3. Aguinaldo duodécimas de la gestión del retiro
        $inicioAnioRetiro = Carbon::create($retiro->year, 1, 1);
        $desdeAguinaldo = $ingreso->greaterThan($inicioAnioRetiro) ? $ingreso : $inicioAnioRetiro;
        $diasAguinaldo = (int) $desdeAguinaldo->diffInDays($retiro) + 1;
        $aguinaldo = round(($promedio / 360) * min(360, $diasAguinaldo), 2);

        // 4. Vacaciones no gozadas (promedio / 30 * días pendientes)
        $vacaciones = round(($promedio / 30) * (int) $validated['dias_vacacion_pendiente'], 2);

        $otros = (float) ($validated['otros_ingresos'] ?? 0);
        $deducciones = (float) ($validated['deducciones'] ?? 0);

        $totalLiquido = round($indemnizacion + $desahucio + $aguinaldo + $vacaciones + $otros - $deducciones, 2);

        Finiquito::create([
            'empleado_id'             => $empleado->id,
            'fecha_retiro'            => $validated['fecha_retiro'],
            'motivo_retiro'           => $validated['motivo_retiro'],
            'sueldo_promedio'         => $promedio,
            'anios_servicio'          => $anios,
            'meses_servicio'          => $meses,
            'dias_servicio'           => $dias,
            'monto_indemnizacion'     => $indemnizacion,
            'monto_desahucio'         => $desahucio,
            'monto_aguinaldo'         => $aguinaldo,
            'dias_vacacion_pendiente' => $validated['dias_vacacion_pendiente'],
            'monto_vacacion'          => $vacaciones,
            'otros_ingresos'          => $otros,
            'deducciones'             => $deducciones,
            'total_liquido_finiquito' => $totalLiquido,
            'estado'                  => 'Borrador',
            'elaborado_por'           => Auth::id(),
        ]);

        return redirect()->route('finiquitos.index')
            ->with('success', 'Liquidación de Finiquito calculada correctamente.');
    }

    public function cerrar(Finiquito $finiquito)
    {
        $finiquito->update(['estado' => 'Pagado / Cerrado']);
        $finiquito->empleado->update(['estado' => 'Retirado']);

        return back()->with('success', 'Finiquito cerrado y empleado marcado como Retirado.');
    }

    public function documento(Finiquito $finiquito)
    {
        $finiquito->load(['empleado.cargo.departamento', 'empleado.sucursal']);
        return view('admin.finiquitos.documento', compact('finiquito'));
    }

    public function destroy(Finiquito $finiquito)
    {
        if ($finiquito->estado === 'Pagado / Cerrado') {
            return back()->with('error', 'No se puede eliminar un finiquito cerrado.');
        }

        $finiquito->delete();
        return back()->with('success', 'Borrador de finiquito eliminado.');
    }
}
