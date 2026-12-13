<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Contrato de Trabajo - {{ $empleado->nombre_completo }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .hoja-doc { box-shadow: none !important; margin: 0 auto !important; }
        }
    </style>
</head>
<body class="bg-slate-200 py-8 px-4 font-serif text-slate-900">

    <div class="max-w-4xl mx-auto mb-4 flex justify-end no-print font-sans">
        <button onclick="window.print()" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow cursor-pointer">
            Imprimir / Guardar Contrato PDF
        </button>
    </div>

    <div class="hoja-doc max-w-4xl mx-auto bg-white p-12 shadow-xl text-sm leading-relaxed">
        <!-- Membrete con Logo -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4 mb-6">
            <div>
                @if(file_exists(public_path('img/logo.png')))
                    <img src="{{ asset('img/logo.png') }}" alt="THE GAME S.R.L." class="h-16 w-auto object-contain">
                @else
                    <div class="border-2 border-black px-4 py-1 font-sans font-extrabold">THE GAME S.R.L.</div>
                @endif
            </div>
            <div class="text-right font-sans text-xs text-slate-600">
                <p class="font-bold text-slate-900 text-sm">THE GAME S.R.L.</p>
                <p>Santa Cruz de la Sierra - Bolivia</p>
                <p>Dpto. de Recursos Humanos · Cód: {{ $empleado->codigo }}</p>
            </div>
        </div>

        <h1 class="text-center font-sans font-extrabold text-base uppercase underline underline-offset-4 mb-6">
            CONTRATO INDIVIDUAL DE TRABAJO ({{ strtoupper($empleado->tipo_contrato) }})
        </h1>

        <p class="text-justify mb-4">
            Conste por el presente Contrato Individual de Trabajo, que se suscribe al amparo de la Ley General del Trabajo, su Decreto Reglamentario y disposiciones laborales vigentes en el Estado Plurinacional de Bolivia, al tenor de las siguientes cláusulas:
        </p>

        <p class="text-justify mb-3">
            <strong>PRIMERA (DE LAS PARTES).-</strong> Intervienen en la celebración del presente contrato:
            <strong>1.1. THE GAME S.R.L.</strong>, legalmente establecida en la ciudad de Santa Cruz de la Sierra, que en adelante se denominará simplemente el <strong>EMPLEADOR</strong>; y
            <strong>1.2. {{ strtoupper($empleado->nombre_completo) }}</strong>, mayor de edad, hábil por derecho, con Cédula de Identidad N.º <strong>{{ $empleado->ci }} {{ $empleado->expedido }}</strong>, con domicilio en {{ $empleado->direccion ?? 'esta ciudad de Santa Cruz de la Sierra' }}, que en adelante se denominará el <strong>TRABAJADOR</strong>.
        </p>

        <p class="text-justify mb-3">
            <strong>SEGUNDA (OBJETO Y CARGO).-</strong> El EMPLEADOR contrata los servicios personales y lícitos del TRABAJADOR para desempeñar el cargo de <strong>{{ strtoupper($empleado->cargo->nombre) }}</strong> en el área de <strong>{{ $empleado->cargo->departamento->nombre }}</strong>, cumpliendo sus funciones en la sucursal <strong>{{ $empleado->sucursal->nombre }}</strong> ({{ $empleado->sucursal->ciudad }}), con dedicación, eficiencia y sujeción a los reglamentos internos de la empresa.
        </p>

        <p class="text-justify mb-3">
            <strong>TERCERA (REMUNERACIÓN).-</strong> Por los servicios prestados, el EMPLEADOR pagará al TRABAJADOR un haber básico mensual de <strong>Bs {{ number_format($empleado->haber_basico, 2, '.', ',') }}</strong>, suma sobre la cual se efectuarán los aportes y retenciones establecidos por la legislación boliviana vigente (Gestora Pública de la Seguridad Social y Caja Nacional de Salud).
        </p>

        <p class="text-justify mb-3">
            <strong>CUARTA (VIGENCIA Y MODALIDAD).-</strong> El presente contrato es de carácter <strong>{{ $empleado->tipo_contrato }}</strong> y entra en vigencia a partir del <strong>{{ $empleado->fecha_ingreso->translatedFormat('d \d\e F \d\e Y') }}</strong>, sujetándose al periodo de prueba de noventa (90) días previsto por ley cuando corresponda.
        </p>

        <p class="text-justify mb-6">
            <strong>QUINTA (CONFORMIDAD).-</strong> En señal de plena conformidad con todas y cada una de las cláusulas precedentes, ambas partes suscriben el presente documento en dos ejemplares de un mismo tenor y validez legal, en la ciudad de Santa Cruz de la Sierra, a los {{ $empleado->fecha_ingreso->day }} días del mes de {{ $empleado->fecha_ingreso->translatedFormat('F') }} de {{ $empleado->fecha_ingreso->year }}.
        </p>

        <!-- Firmas -->
        <div class="grid grid-cols-2 gap-16 pt-20 text-center font-sans text-xs">
            <div>
                <div class="border-t border-black pt-2 font-bold uppercase">THE GAME S.R.L.</div>
                <p class="text-slate-600">Empleador / Dpto. Recursos Humanos</p>
            </div>
            <div>
                <div class="border-t border-black pt-2 font-bold uppercase">{{ $empleado->nombre_completo }}</div>
                <p class="text-slate-600">C.I. {{ $empleado->ci }} {{ $empleado->expedido }} · Trabajador</p>
            </div>
        </div>
    </div>
</body>
</html>
