<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Certificado de Trabajo - {{ $empleado->nombre_completo }}</title>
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
        <button onclick="window.print()" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-lg shadow cursor-pointer">
            Imprimir / Guardar Certificado PDF
        </button>
    </div>

    <div class="hoja-doc max-w-4xl mx-auto bg-white p-14 shadow-xl text-base leading-loose">
        <!-- Membrete -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-5 mb-10">
            <div>
                @if(file_exists(public_path('img/logo.png')))
                    <img src="{{ asset('img/logo.png') }}" alt="THE GAME S.R.L." class="h-20 w-auto object-contain">
                @else
                    <div class="border-2 border-black px-4 py-1 font-sans font-extrabold">THE GAME S.R.L.</div>
                @endif
            </div>
            <div class="text-right font-sans text-xs text-slate-600">
                <p class="font-bold text-slate-900 text-base">THE GAME S.R.L.</p>
                <p>Santa Cruz de la Sierra - Bolivia</p>
                <p>Departamento de Recursos Humanos</p>
            </div>
        </div>

        <h1 class="text-center font-sans font-extrabold text-xl uppercase tracking-widest underline underline-offset-8 mb-10">
            CERTIFICADO DE TRABAJO
        </h1>

        <p class="text-justify mb-6">
            El Departamento de Recursos Humanos de la empresa <strong>THE GAME S.R.L.</strong>, legalmente constituida en la ciudad de Santa Cruz de la Sierra, Estado Plurinacional de Bolivia, a solicitud de parte interesada:
        </p>

        <p class="font-sans font-bold uppercase tracking-wider mb-4">CERTIFICA QUE:</p>

        <p class="text-justify mb-6">
            El(La) Sr.(a) <strong>{{ strtoupper($empleado->nombre_completo) }}</strong>, con Cédula de Identidad N.º <strong>{{ $empleado->ci }} {{ $empleado->expedido }}</strong>, presta sus servicios laborales en nuestra institución desde el <strong>{{ $empleado->fecha_ingreso->translatedFormat('d \d\e F \d\e Y') }}</strong> hasta la fecha, desempeñando el cargo de <strong>{{ strtoupper($empleado->cargo->nombre) }}</strong> en el departamento de <strong>{{ $empleado->cargo->departamento->nombre }}</strong> (Sucursal {{ $empleado->sucursal->nombre }}).
        </p>

        <p class="text-justify mb-10">
            Durante el tiempo de permanencia en la empresa, ha demostrado responsabilidad, honestidad y eficiencia en las labores encomendadas. Se extiende el presente certificado a petición del interesado para los fines que estime convenientes.
        </p>

        <p class="text-right mb-20">
            Santa Cruz de la Sierra, {{ now()->translatedFormat('d \d\e F \d\e Y') }}.
        </p>

        <!-- Firma y Sello -->
        <div class="max-w-xs mx-auto text-center font-sans text-xs pt-10">
            <div class="border-t-2 border-black pt-2 font-bold uppercase">THE GAME S.R.L.</div>
            <p class="text-slate-600 font-semibold">Dpto. de Recursos Humanos</p>
            <p class="text-slate-500">Santa Cruz - Bolivia</p>
        </div>
    </div>
</body>
</html>
