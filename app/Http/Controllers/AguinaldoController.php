<?php

namespace App\Http\Controllers;

use App\Models\Aguinaldo;
use App\Models\AguinaldoDetalle;
use App\Models\Empleado;
use App\Models\PlanillaDetalle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AguinaldoController extends Controller
{
    public function index()
    {
        $aguinaldos = Aguinaldo::with(['generador', 'aprobador'])
            ->withCount('detalles')
            ->orderByDesc('anio')
            ->paginate(10);

        return view('admin.aguinaldos.index', compact('aguinaldos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anio' => ['required', 'integer', 'min:2020', 'max:2100', 'unique:aguinaldos,anio'],
        ]);

        $anio = (int) $validated['anio'];
        $finGestion = Carbon::create($anio, 12, 31);
        $inicioGestion = Carbon::create($anio, 1, 1);

        $empleados = Empleado::whereIn('estado', ['Activo', 'Vacaciones', 'Baja Médica'])
            ->whereDate('fecha_ingreso', '<=', $finGestion)
            ->get();

        if ($empleados->isEmpty()) {
            return back()->with('error', 'No hay empleados elegibles para la gestión ' . $anio . '.');
        }

        DB::transaction(function () use ($anio, $inicioGestion, $finGestion, $empleados) {
            $aguinaldo = Aguinaldo::create([
                'anio'         => $anio,
                'estado'       => 'Borrador',
                'generado_por' => Auth::id(),
            ]);

            $totalGeneral = 0;

            foreach ($empleados as $emp) {
                // Calcular tiempo trabajado dentro de la gestión (máx 12 meses)
                $desde = $emp->fecha_ingreso->greaterThan($inicioGestion) ? $emp->fecha_ingreso : $inicioGestion;
                $totalDiasGestion = min(360, (int) $desde->diffInDays($finGestion) + 1);

                // Ley Bolivia: mínimo 90 días (3 meses) continuos para empleados indefinidos
                if ($totalDiasGestion < 90 && $emp->tipo_contrato === 'Indefinido') {
                    continue;
                }

                $meses = intdiv($totalDiasGestion, 30);
                $dias = $totalDiasGestion % 30;
                if ($meses >= 12) {
                    $meses = 12;
                    $dias = 0;
                }

                // Promedio de últimos 3 meses de planillas aprobadas o haber básico actual
                $ultimos3 = PlanillaDetalle::where('empleado_id', $emp->id)
                    ->whereHas('planilla', fn($q) => $q->where('anio', $anio)->where('estado', 'Aprobada'))
                    ->latest()
                    ->take(3)
                    ->pluck('total_ganado');

                $promedio = $ultimos3->isNotEmpty()
                    ? round((float) $ultimos3->avg(), 2)
                    : (float) $emp->haber_basico;

                // Cálculo duodécimas: (Promedio / 12 * meses) + (Promedio / 360 * días)
                $montoAguinaldo = round((($promedio / 12) * $meses) + (($promedio / 360) * $dias), 2);

                AguinaldoDetalle::create([
                    'aguinaldo_id'      => $aguinaldo->id,
                    'empleado_id'       => $emp->id,
                    'promedio_3_meses'  => $promedio,
                    'meses_trabajados'  => $meses,
                    'dias_trabajados'   => $dias,
                    'liquido_aguinaldo' => $montoAguinaldo,
                ]);

                $totalGeneral += $montoAguinaldo;
            }

            $aguinaldo->update(['total_aguinaldo_general' => $totalGeneral]);
        });

        return redirect()->route('aguinaldos.index')
            ->with('success', 'Planilla de Aguinaldo ' . $anio . ' generada correctamente.');
    }

    public function show(Aguinaldo $aguinaldo)
    {
        $detalles = $aguinaldo->detalles()->with(['empleado.cargo', 'empleado.sucursal'])->get();
        return view('admin.aguinaldos.show', compact('aguinaldo', 'detalles'));
    }

    public function aprobar(Aguinaldo $aguinaldo)
    {
        $aguinaldo->update([
            'estado'       => 'Aprobado',
            'aprobado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Planilla de Aguinaldo aprobada oficialmente.');
    }

    public function boleta(AguinaldoDetalle $detalle)
    {
        $detalle->load(['aguinaldo', 'empleado.cargo.departamento', 'empleado.sucursal']);
        return view('admin.aguinaldos.boleta', compact('detalle'));
    }

    public function destroy(Aguinaldo $aguinaldo)
    {
        if ($aguinaldo->estado === 'Aprobado') {
            return back()->with('error', 'No se puede eliminar un aguinaldo ya aprobado.');
        }

        $aguinaldo->delete();
        return redirect()->route('aguinaldos.index')->with('success', 'Borrador de aguinaldo eliminado.');
    }

    /**
     * Exportar Planilla de Aguinaldo a CSV (UTF-8 BOM para Excel y Abono Bancario).
     */
    public function exportarCsv(Aguinaldo $aguinaldo)
    {
        $aguinaldo->load(['detalles.empleado.cargo', 'detalles.empleado.sucursal']);

        $fileName = "Planilla_Aguinaldo_{$aguinaldo->anio}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($aguinaldo) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Código',
                'Empleado',
                'CI',
                'Expedido',
                'Sucursal',
                'Cargo',
                'Banco',
                'Nro. Cuenta',
                'Promedio Indemnizable (Bs)',
                'Meses Trabajados',
                'Días Trabajados',
                'Líquido Aguinaldo (Bs)',
            ], ';');

            foreach ($aguinaldo->detalles as $det) {
                $emp = $det->empleado;
                fputcsv($file, [
                    $emp->codigo,
                    $emp->nombre_completo,
                    $emp->ci,
                    $emp->expedido,
                    $emp->sucursal->nombre,
                    $emp->cargo->nombre,
                    $emp->banco ?? 'Pago en Efectivo / Cheque',
                    $emp->numero_cuenta ?? '',
                    number_format((float) $det->promedio_3_meses, 2, '.', ''),
                    $det->meses_trabajados,
                    $det->dias_trabajados,
                    number_format((float) $det->liquido_aguinaldo, 2, '.', ''),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
