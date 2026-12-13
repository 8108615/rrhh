<x-guest-layout>
    <div class="bg-[#1e2538] border border-slate-700/70 rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Panel Izquierdo: Identidad Corporativa THE GAME S.R.L. -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#232f54] via-[#1c243b] to-[#151a28] p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-700/60 relative overflow-hidden">

            <!-- Patrón decorativo -->
            <div class="absolute inset-0 opacity-10 pointer-events-none"
                 style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 20px 20px;">
            </div>

            <div class="relative z-10">
                <!-- Logo de la Empresa -->
                <div class="inline-flex items-center justify-center p-3.5 bg-white/95 rounded-2xl shadow-xl mb-6">
                    @if(file_exists(public_path('img/logo.png')))
                        <img src="{{ asset('img/logo.png') }}" alt="THE GAME S.R.L." class="h-16 w-auto object-contain">
                    @else
                        <span class="text-slate-900 font-extrabold text-xl tracking-wider px-2">THE GAME S.R.L.</span>
                    @endif
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 mb-3">
                    <i class="fa-solid fa-location-dot text-emerald-400"></i>
                    Santa Cruz de la Sierra · Bolivia
                </span>

                <h2 class="text-2xl font-extrabold text-white tracking-tight leading-snug">
                    THE GAME S.R.L.
                </h2>
                <p class="text-sm text-indigo-200/80 font-medium mt-1">
                    Portal de Gestión de Talento Humano y Nómina
                </p>
            </div>

            <!-- Características del sistema al pie del panel izquierdo -->
            <div class="relative z-10 mt-8 pt-6 border-t border-white/10 space-y-2.5 text-xs text-slate-300">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-shield-halved text-indigo-400 w-4 text-center"></i>
                    <span>Acceso seguro por roles y permisos</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-file-invoice-dollar text-emerald-400 w-4 text-center"></i>
                    <span>Planillas, boletas y beneficios sociales</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-clock text-amber-400 w-4 text-center"></i>
                    <span>Control de asistencia y vacaciones</span>
                </div>
            </div>
        </div>

        <!-- Panel Derecho: Formulario de Inicio de Sesión -->
        <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h1 class="text-xl sm:text-2xl font-bold text-white">
                    Bienvenido de nuevo
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Ingresa tus credenciales institucionales para acceder al panel.
                </p>
            </div>

            <!-- Mensaje de estado de sesión -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-xs text-emerald-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Alerta de Errores de Autenticación -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-rose-200">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>No se pudo iniciar sesión:</span>
                    </div>
                    <ul class="list-disc list-inside pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        Correo Electrónico
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="usuario@thegame.com.bo"
                               class="w-full pl-10 pr-4 py-2.5 bg-[#151a28] border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500 transition-colors">
                    </div>
                </div>

                <!-- Contraseña con botón mostrar/ocultar -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Contraseña
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </span>
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-10 pr-11 py-2.5 bg-[#151a28] border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500 transition-colors">

                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white focus:outline-none"
                                title="Mostrar / Ocultar contraseña">
                            <i class="fa-solid text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Recordar Sesión -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="rounded bg-[#151a28] border-slate-700 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-xs text-slate-400 hover:text-slate-300">Mantener sesión iniciada</span>
                    </label>
                </div>

                <!-- Botón Ingresar -->
                <div class="pt-1">
                    <button type="submit"
                            class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white text-sm font-bold uppercase tracking-wider rounded-xl shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2 transition-all cursor-pointer">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Ingresar al Sistema</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
