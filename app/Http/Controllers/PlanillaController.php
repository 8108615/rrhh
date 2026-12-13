<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Planilla;
use App\Models\PlanillaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanillaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $anio = $request->input('anio');

        $planillas = Planilla::with(['generador', 'aprobador'])
            ->withCount('detalles')
            ->when($anio, fn($q) => $q->where('anio', $anio))
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->paginate($perPage)
            ->withQueryString();

        // Boletas propias si el usuario está vinculado a un empleado
        $misBoletas = Auth::user()->empleado
            ? PlanillaDetalle::with('planilla')
                ->where('empleado_id', Auth::user()->empleado->id)
                ->whereHas('planilla', fn($q) => $q->where('estado', 'Aprobada'))
                ->latest()
                ->get()
            : collect();

        return view('admin.planillas.index', compact('planillas', 'misBoletas', 'perPage', 'anio'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mes'          => ['required', 'integer', 'between:1,12'],
            'anio'         => ['required', 'integer', 'min:2020', 'max:2100'],
            'smn_aplicado' => ['required', 'numeric', 'min:1'],
        ]);

        if (Planilla::where('mes', $validated['mes'])->where('anio', $validated['anio'])->exists()) {
            return back()->with('error', 'Ya existe una planilla generada para ese mes y año.');
        }

        $empleados = Empleado::whereIn('estado', ['Activo', 'Vacaciones', 'Baja Médica'])->get();

        if ($empleados->isEmpty()) {
            return back()->with('error', 'No hay empleados activos para generar la planilla.');
        }

        DB::transaction(function () use ($validated, $empleados) {
            $planilla = Planilla::create([
                'mes'          => $validated['mes'],
                'anio'         => $validated['anio'],
                'smn_aplicado' => $validated['smn_aplicado'],
                'estado'       => 'Borrador',
                'generado_por' => Auth::id(),
            ]);

            $totalGanadoGen = 0;
            $totalDescGen = 0;
            $totalLiquidoGen = 0;

            foreach ($empleados as $emp) {
                $haberBasico = (float) $emp->haber_basico;
                $bonoAntiguedad = $this->calcularBonoAntiguedad($emp->anios_antiguedad, (float) $validated['smn_aplicado']);
                $totalGanado = round($haberBasico + $bonoAntiguedad, 2);

                // Aporte Laboral Gestora Pública Bolivia: 12.71%
                $aporteGestora = round($totalGanado * 0.1271, 2);
                $liquidoPagable = round($totalGanado - $aporteGestora, 2);

                PlanillaDetalle::create([
                    'planilla_id'      => $planilla->id,
                    'empleado_id'      => $emp->id,
                    'dias_trabajados'  => 30,
                    'haber_basico'     => $haberBasico,
                    'bono_antiguedad'  => $bonoAntiguedad,
                    'otros_bonos'      => 0,
                    'total_ganado'     => $totalGanado,
                    'aporte_gestora'   => $aporteGestora,
                    'otros_descuentos' => 0,
                    'liquido_pagable'  => $liquidoPagable,
                ]);

                $totalGanadoGen += $totalGanado;
                $totalDescGen += $aporteGestora;
                $totalLiquidoGen += $liquidoPagable;
            }

            $planilla->update([
                'total_ganado_general'     => $totalGanadoGen,
                'total_descuentos_general' => $totalDescGen,
                'total_liquido_general'    => $totalLiquidoGen,
            ]);
        });

        return redirect()->route('planillas.index')
            ->with('success', 'Planilla de sueldos generada en estado Borrador.');
    }

    public function show(Request $request, Planilla $planilla)
    {
        $search = $request->input('search');

        $detalles = $planilla->detalles()
            ->with(['empleado.cargo', 'empleado.sucursal'])
            ->when($search, function ($query, $search) {
                $query->whereHas('empleado', function ($q) use ($search) {
                    $q->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%")
                      ->orWhere('ci', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('admin.planillas.show', compact('planilla', 'detalles', 'search'));
    }

    /**
     * Ajustar bonos o descuentos individuales mientras la planilla esté en Borrador.
     */
    public function actualizarDetalle(Request $request, PlanillaDetalle $detalle)
    {
        if ($detalle->planilla->estado === 'Aprobada') {
            return back()->with('error', 'No se puede modificar una planilla ya aprobada.');
        }

        $validated = $request->validate([
            'dias_trabajados'  => ['required', 'integer', 'min:1', 'max:30'],
            'otros_bonos'      => ['required', 'numeric', 'min:0'],
            'otros_descuentos' => ['required', 'numeric', 'min:0'],
        ]);

        // Proporcional a días trabajados (base 30 días)
        $haberProporcional = round(((float) $detalle->empleado->haber_basico / 30) * $validated['dias_trabajados'], 2);
        $totalGanado = round($haberProporcional + (float) $detalle->bono_antiguedad + (float) $validated['otros_bonos'], 2);
        $aporteGestora = round($totalGanado * 0.1271, 2);
        $liquidoPagable = round($totalGanado - $aporteGestora - (float) $validated['otros_descuentos'], 2);

        $detalle->update([
            'dias_trabajados'  => $validated['dias_trabajados'],
            'haber_basico'     => $haberProporcional,
            'otros_bonos'      => $validated['otros_bonos'],
            'total_ganado'     => $totalGanado,
            'aporte_gestora'   => $aporteGestora,
            'otros_descuentos' => $validated['otros_descuentos'],
            'liquido_pagable'  => $liquidoPagable,
        ]);

        // Recalcular totales de cabecera
        $planilla = $detalle->planilla;
        $planilla->update([
            'total_ganado_general'     => $planilla->detalles()->sum('total_ganado'),
            'total_descuentos_general' => $planilla->detalles()->sum(DB::raw('aporte_gestora + otros_descuentos')),
            'total_liquido_general'    => $planilla->detalles()->sum('liquido_pagable'),
        ]);

        return back()->with('success', 'Detalle salarial actualizado.');
    }

    public function aprobar(Planilla $planilla)
    {
        $planilla->update([
            'estado'       => 'Aprobada',
            'aprobado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Planilla aprobada oficialmente. Las boletas ya están disponibles.');
    }

    public function boleta(PlanillaDetalle $detalle)
    {
        $detalle->load(['planilla', 'empleado.cargo.departamento', 'empleado.sucursal']);
        return view('admin.planillas.boleta', compact('detalle'));
    }

    public function destroy(Planilla $planilla)
    {
        if ($planilla->estado === 'Aprobada') {
            return back()->with('error', 'No se puede eliminar una planilla aprobada.');
        }

        $planilla->delete();
        return redirect()->route('planillas.index')->with('success', 'Borrador de planilla eliminado.');
    }

    /**
     * Escala oficial de Bono de Antigüedad Bolivia (sobre 3 SMN).
     */
    private function calcularBonoAntiguedad(int $anios, float $smn): float
    {
        $porcentaje = match (true) {
            $anios >= 25 => 0.50,
            $anios >= 20 => 0.42,
            $anios >= 15 => 0.34,
            $anios >= 11 => 0.26,
            $anios >= 8  => 0.18,
            $anios >= 5  => 0.11,
            $anios >= 2  => 0.05,
            default      => 0.00,
        };

        return round((3 * $smn) * $porcentaje, 2);
    }

    /**
     * Exportar Planilla de Sueldos a CSV (UTF-8 BOM para Excel y Abono Bancario Bolivia).
     */
    public function exportarCsv(Planilla $planilla)
    {
        $planilla->load(['detalles.empleado.cargo', 'detalles.empleado.sucursal']);

        $fileName = "Planilla_Sueldos_{$planilla->nombre_mes}_{$planilla->anio}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($planilla) {
            $file = fopen('php://output', 'w');
            // BOM UTF-8 para reconocimiento automático de acentos en Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Código',
                'Empleado',
                'CI',
                'Expedido',
                'Sucursal',
                'Cargo',
                'NUA / CUA Gestora',
                'Banco',
                'Nro. Cuenta',
                'Días Trab.',
                'Haber Básico (Bs)',
                'Bono Antigüedad (Bs)',
                'Otros Bonos (Bs)',
                'Total Ganado (Bs)',
                'Aporte Gestora 12.71% (Bs)',
                'Otros Descuentos (Bs)',
                'Líquido Pagable (Bs)',
            ], ';');

            foreach ($planilla->detalles as $det) {
                $emp = $det->empleado;
                fputcsv($file, [
                    $emp->codigo,
                    $emp->nombre_completo,
                    $emp->ci,
                    $emp->expedido,
                    $emp->sucursal->nombre,
                    $emp->cargo->nombre,
                    $emp->nua_cua ?? '',
                    $emp->banco ?? 'Pago en Efectivo / Cheque',
                    $emp->numero_cuenta ?? '',
                    $det->dias_trabajados,
                    number_format((float) $det->haber_basico, 2, '.', ''),
                    number_format((float) $det->bono_antiguedad, 2, '.', ''),
                    number_format((float) $det->otros_bonos, 2, '.', ''),
                    number_format((float) $det->total_ganado, 2, '.', ''),
                    number_format((float) $det->aporte_gestora, 2, '.', ''),
                    number_format((float) $det->otros_descuentos, 2, '.', ''),
                    number_format((float) $det->liquido_pagable, 2, '.', ''),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
