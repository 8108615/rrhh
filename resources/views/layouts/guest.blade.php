<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Iniciar Sesión - {{ config('app.name', 'RRHH THE GAME S.R.L.') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#111623] text-slate-200 selection:bg-indigo-500 selection:text-white">
    <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 relative overflow-hidden">

        <!-- Efectos de iluminación ambiental en el fondo -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Contenedor Principal -->
        <div class="w-full max-w-4xl relative z-10">
            {{ $slot }}
        </div>

        <!-- Pie de página institucional -->
        <footer class="mt-8 text-center text-xs text-slate-500 relative z-10">
            <p class="font-semibold text-slate-400">THE GAME S.R.L. · Sistema Integral de Gestión de Recursos Humanos</p>
            <p class="mt-0.5">Santa Cruz de la Sierra · Estado Plurinacional de Bolivia · &copy; {{ date('Y') }}</p>
        </footer>
    </div>
</body>
</html>
