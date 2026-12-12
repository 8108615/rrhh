<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Boleta de Pago - {{ $detalle->empleado->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-slate-200 py-8 px-4 font-sans text-slate-800">

    <!-- Botón Imprimir -->
    <div class="max-w-3xl mx-auto mb-4 flex justify-end gap-3 no-print">
        <button onclick="window.print()" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow">
            Imprimir / Guardar PDF
        </button>
    </div>

    <!-- Boleta de Pago -->
    <div class="max-w-3xl mx-auto bg-white border border-slate-300 shadow-lg p-8">
        <!-- Encabezado Empresa -->
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-4">
            <div>
                <h1 class="text-xl font-extrabold uppercase tracking-wider text-slate-900">RRHH THEGAME S.R.L.</h1>
                <p class="text-xs text-slate-600">Santa Cruz de la Sierra - Bolivia</p>
                <p class="text-xs text-slate-600">Sucursal: {{ $detalle->empleado->sucursal->nombre }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-slate-900 text-white text-xs font-bold uppercase tracking-widest">
                    Papeleta de Pago
                </span>
                <p class="text-sm font-bold mt-1 uppercase">{{ $detalle->planilla->nombre_mes }} {{ $detalle->planilla->anio }}</p>
                <p class="text-[11px] text-slate-500">Expresado en Bolivianos (Bs)</p>
            </div>
        </div>

        <!-- Datos del Empleado -->
        <div class="grid grid-cols-2 gap-4 py-4 border-b border-slate-300 text-xs">
            <div class="space-y-1">
                <p><span class="font-bold text-slate-600">Código:</span> {{ $detalle->empleado->codigo }}</p>
                <p><span class="font-bold text-slate-600">Empleado:</span> {{ $detalle->empleado->nombre_completo }}</p>
                <p><span class="font-bold text-slate-600">C.I.:</span> {{ $detalle->empleado->ci }} {{ $detalle->empleado->expedido }}</p>
                <p><span class="font-bold text-slate-600">Cargo:</span> {{ $detalle->empleado->cargo->nombre }}</p>
            </div>
            <div class="space-y-1">
                <p><span class="font-bold text-slate-600">Fecha Ingreso:</span> {{ $detalle->empleado->fecha_ingreso->format('d/m/Y') }}</p>
                <p><span class="font-bold text-slate-600">Días Trabajados:</span> {{ $detalle->dias_trabajados }} días</p>
                <p><span class="font-bold text-slate-600">NUA / CUA Gestora:</span> {{ $detalle->empleado->nua_cua ?? 'N/A' }}</p>
                <p><span class="font-bold text-slate-600">Matrícula CNS:</span> {{ $detalle->empleado->matricula_cns ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Ingresos vs Descuentos -->
        <div class="grid grid-cols-2 gap-6 py-4 text-xs">
            <!-- Columna Ingresos -->
            <div class="border border-slate-300 rounded p-4">
                <h3 class="font-bold uppercase text-slate-700 border-b border-slate-300 pb-1.5 mb-2">Ingresos / Haberes</h3>
                <div class="space-y-1.5">
                    <div class="flex justify-between">
                        <span>Haber Básico ({{ $detalle->dias_trabajados }} días)</span>
                        <span class="font-mono">{{ number_format($detalle->haber_basico, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Bono de Antigüedad</span>
                        <span class="font-mono">{{ number_format($detalle->bono_antiguedad, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Otros Bonos / Comisiones</span>
                        <span class="font-mono">{{ number_format($detalle->otros_bonos, 2) }}</span>
                    </div>
                </div>
                <div class="flex justify-between font-bold border-t border-slate-400 pt-2 mt-4">
                    <span>TOTAL GANADO</span>
                    <span class="font-mono">Bs {{ number_format($detalle->total_ganado, 2) }}</span>
                </div>
            </div>

            <!-- Columna Descuentos -->
            <div class="border border-slate-300 rounded p-4">
                <h3 class="font-bold uppercase text-slate-700 border-b border-slate-300 pb-1.5 mb-2">Descuentos de Ley</h3>
                <div class="space-y-1.5">
                    <div class="flex justify-between">
                        <span>Aporte Gestora Pública (12.71%)</span>
                        <span class="font-mono">{{ number_format($detalle->aporte_gestora, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Otros Descuentos / Anticipos</span>
                        <span class="font-mono">{{ number_format($detalle->otros_descuentos, 2) }}</span>
                    </div>
                </div>
                <div class="flex justify-between font-bold border-t border-slate-400 pt-2 mt-9">
                    <span>TOTAL DESCUENTOS</span>
                    <span class="font-mono">Bs {{ number_format($detalle->aporte_gestora + $detalle->otros_descuentos, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Líquido Pagable -->
        <div class="bg-slate-100 border border-slate-400 rounded p-4 flex justify-between items-center mt-2">
            <span class="text-sm font-extrabold uppercase text-slate-800">Líquido Pagable a Recibir:</span>
            <span class="text-lg font-extrabold font-mono text-slate-900">Bs {{ number_format($detalle->liquido_pagable, 2) }}</span>
        </div>

        <!-- Firmas -->
        <div class="grid grid-cols-2 gap-12 pt-16 pb-4 text-center text-xs">
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">RECURSOS HUMANOS</p>
                <p class="text-slate-500">Firma y Sello Autorizado</p>
            </div>
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">{{ $detalle->empleado->nombre_completo }}</p>
                <p class="text-slate-500">CI: {{ $detalle->empleado->ci }} {{ $detalle->empleado->expedido }} · Recibí Conforme</p>
            </div>
        </div>
    </div>
</body>
</html>
