<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RRHH · THE GAME S.R.L.</title>

    <!-- Favicon Pestaña Navegador -->
    <link rel="icon" type="image/png" href="{{ asset('img/LOGO CON BODE AZUL.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/LOGO CON BODE AZUL.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-[#0b0f19] text-slate-200 selection:bg-indigo-500 selection:text-white">
    {{ $slot }}
</body>
</html>
