<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Boleta de Pago - {{ $detalle->empleado->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .hoja-boleta { box-shadow: none !important; margin: 0 auto !important; }
        }
    </style>
</head>
<body class="bg-slate-200 py-8 px-4 font-sans text-black">

    <!-- Barra de acciones (No se imprime) -->
    <div class="max-w-3xl mx-auto mb-4 flex justify-end gap-3 no-print">
        <button onclick="window.print()" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-lg shadow cursor-pointer">
            Imprimir / Guardar PDF
        </button>
    </div>

    <!-- Boleta Oficial THE GAME S.R.L. -->
    <div class="hoja-boleta max-w-3xl mx-auto bg-white p-8 shadow-xl">

        <!-- Cabecera con Logo a la izquierda y Título centrado -->
        <div class="relative flex items-center justify-center mb-4 min-h-[70px]">
            <div class="absolute left-0 top-0">
                @if(file_exists(public_path('img/logo.png')))
                    <img src="{{ asset('img/logo.png') }}" alt="THE GAME S.R.L." class="h-16 w-auto object-contain">
                @else
                    <div class="border-2 border-black px-3 py-1 font-extrabold text-sm">THE GAME</div>
                @endif
            </div>
            <h1 class="text-lg font-extrabold uppercase tracking-wide underline decoration-2 underline-offset-4">
                BOLETA DE PAGO
            </h1>
        </div>

        <!-- Fila Empresa fuera del recuadro superior (tal como el modelo) -->
        <div class="grid grid-cols-12 text-xs font-bold mb-1 px-1">
            <div class="col-span-4 uppercase">EMPRESA:</div>
            <div class="col-span-8 uppercase">THE GAME S.R.L.</div>
        </div>

        <!-- Cuadro Principal con Bordes Gruesos -->
        <div class="border-2 border-black text-xs">

            <!-- Sección 1: Datos del Trabajador -->
            <div class="p-2.5 border-b-2 border-black space-y-1">
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">NOMBRE:</div>
                    <div class="col-span-8 font-semibold">{{ $detalle->empleado->nombre_completo }}</div>
                </div>
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">C.I.</div>
                    <div class="col-span-8 font-semibold">{{ $detalle->empleado->ci }} {{ $detalle->empleado->expedido }}</div>
                </div>
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">CARGO:</div>
                    <div class="col-span-8 font-semibold">{{ $detalle->empleado->cargo->nombre }}</div>
                </div>
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">SALARIO BASICO:</div>
                    <div class="col-span-8 font-semibold">{{ number_format($detalle->empleado->haber_basico, 2, '.', ',') }}</div>
                </div>
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">PERIODO DE PAGO:</div>
                    <div class="col-span-8 font-semibold lowercase">
                        {{ strtolower(substr($detalle->planilla->nombre_mes, 0, 3)) }}-{{ substr($detalle->planilla->anio, -2) }}
                    </div>
                </div>
                <div class="grid grid-cols-12">
                    <div class="col-span-4 font-bold uppercase">DIAS TRABAJADOS:</div>
                    <div class="col-span-8 font-semibold">{{ $detalle->dias_trabajados }}</div>
                </div>
            </div>

            <!-- Sección 2: Ingresos vs Descuentos -->
            <div class="grid grid-cols-2 border-b-2 border-black">
                <!-- Columna Izquierda: INGRESOS -->
                <div class="p-2.5 border-r-2 border-black flex flex-col justify-between min-h-[135px]">
                    <div>
                        <p class="font-bold uppercase text-center mb-2">INGRESOS</p>
                        <div class="space-y-1">
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">SUELDO:</span>
                                <span class="font-mono">{{ number_format($detalle->haber_basico, 2, '.', ',') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">BONOS:</span>
                                <span class="font-mono">{{ number_format($detalle->bono_antiguedad + $detalle->otros_bonos, 2, '.', ',') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">OTROS:</span>
                                <span class="font-mono">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: DESCUENTOS -->
                <div class="p-2.5 flex flex-col justify-between min-h-[135px]">
                    <div>
                        <p class="font-bold uppercase mb-2">DESCUENTOS</p>
                        <div class="space-y-1">
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">ANTICIPOS</span>
                                <span class="font-mono">{{ number_format($detalle->otros_descuentos, 2, '.', ',') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">AFP / GESTORA:</span>
                                <span class="font-mono">{{ number_format($detalle->aporte_gestora, 2, '.', ',') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold uppercase">RC-IVA</span>
                                <span class="font-mono">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 3: Fila Total Ganado vs Total Descuentos -->
            <div class="grid grid-cols-2 border-b-2 border-black font-bold">
                <div class="px-2.5 py-1.5 border-r-2 border-black flex justify-between">
                    <span>TOTAL GANADO &nbsp;&nbsp; Bs.</span>
                    <span class="font-mono">{{ number_format($detalle->total_ganado, 2, '.', ',') }}</span>
                </div>
                <div class="px-2.5 py-1.5 flex justify-between">
                    <span>TOTAL DESC.</span>
                    <span class="font-mono">{{ number_format($detalle->aporte_gestora + $detalle->otros_descuentos, 2, '.', ',') }}</span>
                </div>
            </div>

            <!-- Sección 4: Fila Líquido Pagable -->
            <div class="grid grid-cols-2 font-extrabold text-sm">
                <div class="px-2.5 py-1.5 border-r-2 border-black">
                    LIQUIDO PAGABLE &nbsp;&nbsp; Bs.
                </div>
                <div class="px-2.5 py-1.5 text-right font-mono">
                    {{ number_format($detalle->liquido_pagable, 2, '.', ',') }}
                </div>
            </div>
        </div>

        <!-- Firmas y Fecha al pie -->
        <div class="grid grid-cols-2 gap-16 pt-16 px-8 text-center text-xs">
            <div>
                <div class="border-t border-black pt-1 font-semibold">Recibí Conforme</div>
            </div>
            <div>
                <div class="border-t border-black pt-1 font-semibold">The Game S.R.L.</div>
                <div class="text-[11px] text-slate-600">Dpto. de Recursos Humanos</div>
            </div>
        </div>

        <div class="text-center text-xs font-semibold mt-8">
            @php
                $ultimoDiaMes = \Carbon\Carbon::create($detalle->planilla->anio, $detalle->planilla->mes, 1)->endOfMonth();
            @endphp
            Santa Cruz, {{ $ultimoDiaMes->day }} de {{ $detalle->planilla->nombre_mes }} {{ $detalle->planilla->anio }}
        </div>
    </div>
</body>
</html>
