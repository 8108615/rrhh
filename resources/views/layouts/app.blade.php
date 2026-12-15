<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RRHH THEGAME') }}</title>

    <!-- Favicon Pestaña Navegador -->
    <link rel="icon" type="image/png" href="{{ asset('img/LOGO CON BODE AZUL.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/LOGO CON BODE AZUL.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#151a28] text-slate-200" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex flex-col">
        <!-- Barra Superior (Header Estilo Qovex) -->
        <header class="sticky top-0 z-30 h-16 bg-gradient-to-r from-[#232f54] via-[#28355e] to-[#1e2642] border-b border-indigo-500/20 shadow-md flex items-center justify-between px-4 lg:px-6">

            <!-- Izquierda: Botón Hamburguesa (Móvil) + Marca -->
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" type="button"
                        class="lg:hidden p-2 rounded-lg text-slate-200 hover:bg-white/10 focus:outline-none">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500 flex items-center justify-center shadow-lg shadow-indigo-500/40">
                        <i class="fa-solid fa-people-group text-white text-base"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="font-bold tracking-wider text-white text-base block">RRHH THEGAME</span>
                        <span class="text-[10px] uppercase tracking-widest text-indigo-300 hidden sm:block">Santa Cruz · Bolivia</span>
                    </div>
                </a>
            </div>

            <!-- Derecha: Accesos rápidos y Perfil -->
            <div class="flex items-center gap-4">
                <!-- Indicador de Ciudad / Fecha -->
                <div class="hidden md:flex items-center gap-2 text-xs text-indigo-200 bg-white/5 px-3 py-1.5 rounded-full border border-white/10">
                    <i class="fa-solid fa-location-dot text-emerald-400"></i>
                    <span>Santa Cruz, BO</span>
                </div>

                <!-- Dropdown Perfil Usuario -->
                <div x-data="{ userMenu: false }" class="relative">
                    <button @click="userMenu = !userMenu" @click.away="userMenu = false" type="button"
                            class="flex items-center gap-2.5 py-1 px-2 rounded-full hover:bg-white/10 transition-colors focus:outline-none">
                        <img src="{{ Auth::user()->avatar_url }}"
                             alt="{{ Auth::user()->name }}"
                             class="w-8 h-8 rounded-full object-cover border border-indigo-400">
                        <span class="hidden sm:block text-sm font-medium text-white max-w-[160px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-indigo-200"></i>
                    </button>

                    <!-- Menú Desplegable -->
                    <div x-show="userMenu"
                         x-transition
                         class="absolute right-0 mt-2 w-52 bg-[#1e2538] border border-slate-700 rounded-xl shadow-xl py-1.5 z-50 text-sm"
                         style="display: none;">
                        <div class="px-4 py-2 border-b border-slate-700/70">
                            <p class="text-xs text-slate-400">Conectado como</p>
                            <p class="font-semibold text-white truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2.5 px-4 py-2 text-slate-300 hover:bg-indigo-600/20 hover:text-white transition-colors">
                            <i class="fa-solid fa-user-pen w-4 text-indigo-400"></i>
                            <span>Mi Perfil</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-2 text-rose-400 hover:bg-rose-500/10 transition-colors text-left">
                                <i class="fa-solid fa-right-from-bracket w-4"></i>
                                <span>Cerrar Sesión</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Cuerpo Principal: Sidebar + Contenido -->
        <div class="flex flex-1">
            @include('layouts.sidebar')

            <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Cabecera de Página (Breadcrumb / Título) -->
                @isset($header)
                    <div class="px-6 pt-6 pb-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            {{ $header }}
                        </div>
                        <div class="text-xs text-slate-400">
                            Bienvenido a <span class="text-indigo-400 font-semibold">RRHH THEGAME</span>
                        </div>
                    </div>
                @endisset

                <!-- Contenido Dinámico -->
                <div class="p-6 flex-1">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <!-- Alertas Globales con SweetAlert2 -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Operación Exitosa!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Ocurrió un error',
                    text: "{{ session('error') }}",
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Verifica los datos',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
