<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Papeleta Aguinaldo - {{ $detalle->empleado->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none !important; } body { background: white !important; } }</style>
</head>
<body class="bg-slate-200 py-8 px-4 font-sans text-slate-800">
    <div class="max-w-3xl mx-auto mb-4 flex justify-end no-print">
        <button onclick="window.print()" class="px-5 py-2 bg-purple-600 text-white text-sm font-bold rounded-lg shadow">Imprimir Papeleta</button>
    </div>

    <div class="max-w-3xl mx-auto bg-white border border-slate-300 shadow-lg p-8">
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-4">
            <div>
                <h1 class="text-xl font-extrabold uppercase text-slate-900">RRHH THEGAME S.R.L.</h1>
                <p class="text-xs text-slate-600">Santa Cruz de la Sierra - Bolivia</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 bg-slate-900 text-white text-xs font-bold uppercase">Papeleta de Aguinaldo</span>
                <p class="text-sm font-bold mt-1">GESTIÓN {{ $detalle->aguinaldo->anio }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 py-4 border-b border-slate-300 text-xs">
            <div class="space-y-1">
                <p><strong>Empleado:</strong> {{ $detalle->empleado->nombre_completo }}</p>
                <p><strong>C.I.:</strong> {{ $detalle->empleado->ci }} {{ $detalle->empleado->expedido }}</p>
                <p><strong>Cargo:</strong> {{ $detalle->empleado->cargo->nombre }}</p>
            </div>
            <div class="space-y-1">
                <p><strong>Fecha Ingreso:</strong> {{ $detalle->empleado->fecha_ingreso->format('d/m/Y') }}</p>
                <p><strong>Tiempo Computado:</strong> {{ $detalle->meses_trabajados }} meses, {{ $detalle->dias_trabajados }} días</p>
                <p><strong>Promedio Indemnizable:</strong> Bs {{ number_format($detalle->promedio_3_meses, 2) }}</p>
            </div>
        </div>

        <div class="py-6 text-xs">
            <p class="text-slate-600 mb-4">En cumplimiento a la Ley de 18 de diciembre de 1944, se cancela el Aguinaldo de Navidad libre de todo descuento o retención:</p>
            <div class="bg-slate-100 border border-slate-400 rounded p-4 flex justify-between items-center">
                <span class="text-sm font-extrabold uppercase">Líquido Pagable Aguinaldo:</span>
                <span class="text-lg font-extrabold font-mono">Bs {{ number_format($detalle->liquido_aguinaldo, 2) }}</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 pt-14 pb-4 text-center text-xs">
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">RECURSOS HUMANOS</p>
                <p class="text-slate-500">Firma y Sello</p>
            </div>
            <div class="border-t border-slate-500 pt-2">
                <p class="font-bold">{{ $detalle->empleado->nombre_completo }}</p>
                <p class="text-slate-500">Recibí Conforme</p>
            </div>
        </div>
    </div>
</body>
</html>
