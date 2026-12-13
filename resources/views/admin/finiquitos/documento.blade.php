<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Finiquito - {{ $finiquito->empleado->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none !important; } body { background: white !important; } }</style>
</head>
<body class="bg-slate-200 py-8 px-4 font-sans text-slate-800">
    <div class="max-w-3xl mx-auto mb-4 flex justify-end no-print">
        <button onclick="window.print()" class="px-5 py-2 bg-rose-600 text-white text-sm font-bold rounded-lg shadow">Imprimir Finiquito</button>
    </div>

    <div class="max-w-3xl mx-auto bg-white border border-slate-300 shadow-lg p-8 text-xs">
        <div class="text-center border-b-2 border-slate-800 pb-4">
            <h1 class="text-lg font-extrabold uppercase tracking-wider">LIQUIDACIÓN DE FINIQUITO Y BENEFICIOS SOCIALES</h1>
            <p class="text-slate-600">RRHH THEGAME S.R.L. · Santa Cruz de la Sierra - Bolivia</p>
        </div>

        <div class="grid grid-cols-2 gap-4 py-4 border-b border-slate-300">
            <div class="space-y-1">
                <p><strong>Trabajador:</strong> {{ $finiquito->empleado->nombre_completo }}</p>
                <p><strong>C.I.:</strong> {{ $finiquito->empleado->ci }} {{ $finiquito->empleado->expedido }}</p>
                <p><strong>Cargo:</strong> {{ $finiquito->empleado->cargo->nombre }}</p>
                <p><strong>Motivo Retiro:</strong> {{ $finiquito->motivo_retiro }}</p>
            </div>
            <div class="space-y-1">
                <p><strong>Fecha Ingreso:</strong> {{ $finiquito->empleado->fecha_ingreso->format('d/m/Y') }}</p>
                <p><strong>Fecha Retiro:</strong> {{ $finiquito->fecha_retiro->format('d/m/Y') }}</p>
                <p><strong>Tiempo Servicio:</strong> {{ $finiquito->anios_servicio }} año(s), {{ $finiquito->meses_servicio }} mes(es), {{ $finiquito->dias_servicio }} día(s)</p>
                <p><strong>Sueldo Promedio Indemnizable:</strong> Bs {{ number_format($finiquito->sueldo_promedio, 2) }}</p>
            </div>
        </div>

        <table class="w-full my-6 border-collapse border border-slate-300">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-300">
                    <th class="py-2 px-3 text-left">Concepto de Liquidación</th>
                    <th class="py-2 px-3 text-right">Importe (Bs)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <tr>
                    <td class="py-2 px-3">Indemnización por Tiempo de Servicios</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($finiquito->monto_indemnizacion, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-2 px-3">Desahucio (3 sueldos por retiro forzoso)</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($finiquito->monto_desahucio, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-2 px-3">Aguinaldo de Navidad (Duodécimas gestión {{ $finiquito->fecha_retiro->year }})</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($finiquito->monto_aguinaldo, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-2 px-3">Compensación Vacaciones No Gozadas ({{ $finiquito->dias_vacacion_pendiente }} días)</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($finiquito->monto_vacacion, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-2 px-3">Otros Ingresos / Saldos Pendientes</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($finiquito->otros_ingresos, 2) }}</td>
                </tr>
                <tr class="text-rose-700">
                    <td class="py-2 px-3">(-) Deducciones / Anticipos</td>
                    <td class="py-2 px-3 text-right font-mono">- {{ number_format($finiquito->deducciones, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="bg-slate-900 text-white font-bold text-sm">
                    <td class="py-3 px-3 uppercase">Total Líquido a Pagar (Bs):</td>
                    <td class="py-3 px-3 text-right font-mono">Bs {{ number_format($finiquito->total_liquido_finiquito, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="grid grid-cols-2 gap-12 pt-14 pb-4 text-center">
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">REPRESENTANTE LEGAL / RRHH</p>
                <p class="text-slate-500">Firma y Sello Empresa</p>
            </div>
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">{{ $finiquito->empleado->nombre_completo }}</p>
                <p class="text-slate-500">C.I. {{ $finiquito->empleado->ci }} {{ $finiquito->empleado->expedido }} · Conformidad</p>
            </div>
        </div>
    </div>
</body>
</html>
