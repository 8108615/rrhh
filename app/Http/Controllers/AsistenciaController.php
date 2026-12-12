<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Empleado;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->input('fecha', date('Y-m-d'));
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $asistencias = Asistencia::with(['empleado.cargo', 'empleado.sucursal'])
            ->whereDate('fecha', $fecha)
            ->when($search, function ($query, $search) {
                $query->whereHas('empleado', function ($q) use ($search) {
                    $q->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%")
                      ->orWhere('codigo', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $empleados = Empleado::where('estado', 'Activo')->orderBy('apellidos')->get();
        $miEmpleado = Auth::user()->empleado;
        $miAsistenciaHoy = $miEmpleado
            ? Asistencia::where('empleado_id', $miEmpleado->id)->whereDate('fecha', date('Y-m-d'))->first()
            : null;

        return view('admin.asistencias.index', compact(
            'asistencias', 'empleados', 'fecha', 'search', 'perPage', 'miEmpleado', 'miAsistenciaHoy'
        ));
    }

    /**
     * Marcado rápido Entrada / Salida del usuario logueado.
     */
    public function marcarHoy()
    {
        $empleado = Auth::user()->empleado;

        if (!$empleado) {
            return back()->with('error', 'Tu usuario no está vinculado a un expediente de empleado.');
        }

        $hoy = date('Y-m-d');
        $ahora = Carbon::now();
        $registro = Asistencia::where('empleado_id', $empleado->id)->whereDate('fecha', $hoy)->first();

        if (!$registro) {
            // Hora límite estándar 08:30 AM
            $horaLimite = Carbon::today()->setTime(8, 30, 0);
            $minutosAtraso = $ahora->greaterThan($horaLimite) ? (int) $horaLimite->diffInMinutes($ahora) : 0;

            Asistencia::create([
                'empleado_id'    => $empleado->id,
                'fecha'          => $hoy,
                'hora_entrada'   => $ahora->format('H:i:s'),
                'minutos_atraso' => $minutosAtraso,
                'estado'         => $minutosAtraso > 0 ? 'Atraso' : 'Presente',
            ]);

            return back()->with('success', 'Entrada registrada a las ' . $ahora->format('H:i') . '.');
        }

        if (!$registro->hora_salida) {
            $registro->update([
                'hora_salida' => $ahora->format('H:i:s'),
            ]);
            return back()->with('success', 'Salida registrada a las ' . $ahora->format('H:i') . '.');
        }

        return back()->with('error', 'Ya registraste entrada y salida el día de hoy.');
    }

    /**
     * Registro manual por RRHH.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id'  => ['required', 'exists:empleados,id'],
            'fecha'        => ['required', 'date'],
            'hora_entrada' => ['nullable', 'date_format:H:i'],
            'hora_salida'  => ['nullable', 'date_format:H:i'],
            'estado'       => ['required', 'in:Presente,Atraso,Falta,Vacación,Baja Médica'],
            'observacion'  => ['nullable', 'string', 'max:255'],
        ]);

        $minutosAtraso = 0;
        if (!empty($validated['hora_entrada']) && in_array($validated['estado'], ['Presente', 'Atraso'])) {
            $entrada = Carbon::parse($validated['fecha'] . ' ' . $validated['hora_entrada']);
            $limite  = Carbon::parse($validated['fecha'] . ' 08:30:00');
            if ($entrada->greaterThan($limite)) {
                $minutosAtraso = (int) $limite->diffInMinutes($entrada);
            }
        }

        Asistencia::updateOrCreate(
            ['empleado_id' => $validated['empleado_id'], 'fecha' => $validated['fecha']],
            [
                'hora_entrada'   => $validated['hora_entrada'] ?? null,
                'hora_salida'    => $validated['hora_salida'] ?? null,
                'minutos_atraso' => $minutosAtraso,
                'estado'         => $validated['estado'],
                'observacion'    => $validated['observacion'] ?? null,
            ]
        );

        return back()->with('success', 'Registro de asistencia guardado correctamente.');
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();
        return back()->with('success', 'Registro de asistencia eliminado.');
    }
}
