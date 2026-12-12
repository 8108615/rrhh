<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Permiso;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermisoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $estado = $request->input('estado');
        $perPage = $request->input('per_page', 10);

        $permisos = Permiso::with(['empleado.cargo', 'aprobador'])
            ->when(!Auth::user()->can('asistencia.ver') && Auth::user()->empleado, function ($q) {
                // Si es empleado normal, solo ve sus propias solicitudes
                $q->where('empleado_id', Auth::user()->empleado->id);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('empleado', function ($q) use ($search) {
                    $q->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%");
                });
            })
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $empleados = Empleado::where('estado', '!=', 'Retirado')->orderBy('apellidos')->get();

        return view('admin.permisos.index', compact('permisos', 'empleados', 'search', 'estado', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id'      => ['required', 'exists:empleados,id'],
            'tipo'             => ['required', 'in:Vacación Anual,Baja Médica (CNS),Permiso Personal,Licencia Especial,Sin Goce de Haber'],
            'fecha_inicio'     => ['required', 'date'],
            'fecha_fin'        => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'motivo'           => ['required', 'string'],
            'respaldo_archivo' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
        ]);

        $inicio = Carbon::parse($validated['fecha_inicio']);
        $fin = Carbon::parse($validated['fecha_fin']);
        $dias = (int) $inicio->diffInDays($fin) + 1;

        $archivoPath = null;
        if ($request->hasFile('respaldo_archivo')) {
            $archivoPath = $request->file('respaldo_archivo')->store('permisos', 'public');
        }

        Permiso::create([
            'empleado_id'      => $validated['empleado_id'],
            'tipo'             => $validated['tipo'],
            'fecha_inicio'     => $validated['fecha_inicio'],
            'fecha_fin'        => $validated['fecha_fin'],
            'dias_solicitados' => $dias,
            'motivo'           => $validated['motivo'],
            'respaldo_archivo' => $archivoPath,
            'estado'           => 'Pendiente',
        ]);

        return redirect()->route('permisos.index')
            ->with('success', 'Solicitud registrada por ' . $dias . ' día(s). Pendiente de aprobación.');
    }

    public function resolver(Request $request, Permiso $permiso)
    {
        $validated = $request->validate([
            'estado'                => ['required', 'in:Aprobado,Rechazado'],
            'comentario_aprobacion' => ['nullable', 'string', 'max:255'],
        ]);

        $permiso->update([
            'estado'                => $validated['estado'],
            'aprobado_por'          => Auth::id(),
            'comentario_aprobacion' => $validated['comentario_aprobacion'] ?? null,
        ]);

        // Si se aprueba Vacación o Baja Médica, actualizar estado del empleado si aplica hoy
        if ($validated['estado'] === 'Aprobado') {
            $hoy = Carbon::today();
            if ($hoy->between($permiso->fecha_inicio, $permiso->fecha_fin)) {
                if ($permiso->tipo === 'Vacación Anual') {
                    $permiso->empleado->update(['estado' => 'Vacaciones']);
                } elseif ($permiso->tipo === 'Baja Médica (CNS)') {
                    $permiso->empleado->update(['estado' => 'Baja Médica']);
                }
            }
        }

        return back()->with('success', 'Solicitud marcada como ' . $validated['estado'] . '.');
    }

    public function destroy(Permiso $permiso)
    {
        $permiso->delete();
        return back()->with('success', 'Solicitud eliminada.');
    }
}
