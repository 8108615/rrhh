<x-guest-layout>
    <div class="min-h-screen relative flex flex-col justify-between bg-[#070b14] text-white overflow-hidden">

        <!-- Imagen de Fondo (Estadio / Staff THE GAME) -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('img/FONDO.png') }}"
                 alt="THE GAME Fondo"
                 class="w-full h-full object-cover object-center">
            <!-- Capa de contraste sutil para garantizar legibilidad perfecta -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#050a14]/75 via-[#071021]/65 to-[#050a14]/80"></div>
        </div>

        <!-- Contenido Principal (Centrado Verticalmente) -->
        <div class="relative z-10 flex-1 flex items-center justify-center px-6 py-10 lg:px-16">
            <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">

                <!-- =========================================================
                     COLUMNA IZQUIERDA (7 cols): IDENTIDAD Y PROPUESTA DE VALOR
                     ========================================================= -->
                <div class="lg:col-span-7 flex flex-col items-center text-center px-2 sm:px-6">

                    <!-- Escudo Blanco THE GAME -->
                    <div class="mb-6">
                        <img src="{{ asset('img/LOGO CON BORDE BLANCO.png') }}"
                             alt="THE GAME"
                             class="h-24 sm:h-28 w-auto object-contain mx-auto drop-shadow-[0_4px_20px_rgba(255,255,255,0.15)]">
                    </div>

                    <!-- Título Principal -->
                    <h1 class="text-3xl sm:text-4xl xl:text-[42px] font-extrabold tracking-tight text-white leading-tight drop-shadow">
                        Sistema de Recursos <span class="text-[#1d6ff2]">Humanos</span>
                    </h1>

                    <!-- Subtítulo Institucional -->
                    <p class="mt-3.5 text-sm sm:text-base text-slate-200/90 max-w-lg leading-relaxed font-normal">
                        Somos una empresa líder en el mercado boliviano en la producción de eventos deportivos.
                    </p>

                    <!-- 3 Pilares con Íconos -->
                    <div class="grid grid-cols-3 gap-4 sm:gap-8 mt-9 w-full max-w-md">
                        <div class="flex flex-col items-center group">
                            <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 backdrop-blur-sm flex items-center justify-center text-sky-300 group-hover:bg-[#1d6ff2]/20 group-hover:border-[#1d6ff2]/50 transition-all">
                                <i class="fa-solid fa-users text-base"></i>
                            </div>
                            <span class="mt-2.5 text-xs font-semibold text-white">Nuestro Equipo</span>
                        </div>

                        <div class="flex flex-col items-center group">
                            <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 backdrop-blur-sm flex items-center justify-center text-sky-300 group-hover:bg-[#1d6ff2]/20 group-hover:border-[#1d6ff2]/50 transition-all">
                                <i class="fa-regular fa-calendar-check text-base"></i>
                            </div>
                            <span class="mt-2.5 text-xs font-semibold text-white">Grandes Eventos</span>
                        </div>

                        <div class="flex flex-col items-center group">
                            <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 backdrop-blur-sm flex items-center justify-center text-sky-300 group-hover:bg-[#1d6ff2]/20 group-hover:border-[#1d6ff2]/50 transition-all">
                                <i class="fa-regular fa-futbol text-base"></i>
                            </div>
                            <span class="mt-2.5 text-xs font-semibold text-white">El Deporte Nos Une</span>
                        </div>
                    </div>

                    <!-- Ubicación -->
                    <div class="mt-8 inline-flex items-center gap-2 text-xs font-medium text-sky-300/90">
                        <i class="fa-solid fa-location-dot text-[#1d6ff2]"></i>
                        <span>Santa Cruz de la Sierra, Bolivia</span>
                    </div>
                </div>

                <!-- =========================================================
                     COLUMNA DERECHA (5 cols): TARJETA FLOTANTE DE LOGIN
                     ========================================================= -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-[410px] bg-[#0a0e1a]/95 backdrop-blur-md border border-slate-800/90 rounded-2xl p-8 sm:p-9 shadow-[0_20px_60px_rgba(0,0,0,0.75)]">

                        <!-- Escudo Azul THE GAME -->
                        <div class="flex justify-center mb-4">
                            <img src="{{ asset('img/LOGO CON BODE AZUL.png') }}"
                                 alt="THE GAME Escudo Azul"
                                 class="h-16 w-auto object-contain">
                        </div>

                        <!-- Cabecera de la tarjeta -->
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold text-white tracking-tight">
                                Iniciar sesión
                            </h2>
                            <p class="text-xs text-slate-400 mt-1">
                                Accede a tu cuenta de Recursos Humanos
                            </p>
                        </div>

                        <!-- Mensaje de Estado -->
                        @if (session('status'))
                            <div class="mb-4 p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-xs text-emerald-300 flex items-center gap-2">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif

                        <!-- Alertas de Error -->
                        @if ($errors->any())
                            <div class="mb-4 p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-xs text-rose-300">
                                <ul class="space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                                            <span>{{ $error }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Formulario -->
                        <form method="POST" action="{{ route('login') }}" class="space-y-4"
                              x-data="{ showPassword: false, loading: false }"
                              @submit="loading = true">
                            @csrf

                            <!-- Correo Electrónico -->
                            <div>
                                <label for="email" class="block text-[10px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                                    USUARIO O CORREO ELECTRÓNICO
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                        <i class="fa-regular fa-user text-xs"></i>
                                    </span>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                                           required autofocus autocomplete="username"
                                           placeholder="Usuario o correo electrónico"
                                           class="w-full pl-9 pr-3.5 py-2.5 bg-[#0f1526] border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:border-[#1d6ff2] focus:ring-1 focus:ring-[#1d6ff2] transition-colors">
                                </div>
                            </div>

                            <!-- Contraseña -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="password" class="block text-[10px] font-bold uppercase tracking-wider text-slate-300">
                                        CONTRASEÑA
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}"
                                           class="text-[11px] text-[#3b82f6] hover:text-blue-400 underline transition-colors">
                                            ¿Olvidaste tu contraseña?
                                        </a>
                                    @endif
                                </div>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <input id="password" :type="showPassword ? 'text' : 'password'" name="password"
                                           required autocomplete="current-password"
                                           placeholder="Ingresa tu contraseña"
                                           class="w-full pl-9 pr-10 py-2.5 bg-[#0f1526] border border-slate-800 rounded-lg text-xs text-white placeholder-slate-500 focus:border-[#1d6ff2] focus:ring-1 focus:ring-[#1d6ff2] transition-colors">

                                    <button type="button" @click="showPassword = !showPassword"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-300 focus:outline-none"
                                            tabindex="-1">
                                        <i class="fa-regular text-xs" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Recordarme -->
                            <div class="pt-0.5">
                                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                    <input id="remember_me" type="checkbox" name="remember"
                                           class="w-3.5 h-3.5 rounded bg-[#0f1526] border-slate-700 text-[#1d6ff2] focus:ring-0">
                                    <span class="ms-2 text-xs text-slate-300">Recordarme</span>
                                </label>
                            </div>

                            <!-- Botón Ingresar -->
                            <div class="pt-1">
                                <button type="submit" :disabled="loading"
                                        class="w-full py-2.5 px-4 bg-[#1d6ff2] hover:bg-[#165ed4] disabled:opacity-70 text-white text-xs font-bold tracking-wide rounded-lg shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2 transition-all cursor-pointer">
                                    <template x-if="!loading">
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-right-to-bracket"></i>
                                            <span>Ingresar</span>
                                        </span>
                                    </template>
                                    <template x-if="loading">
                                        <span class="flex items-center gap-2">
                                            <i class="fa-solid fa-circle-notch fa-spin"></i>
                                            <span>Ingresando...</span>
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </form>

                        <!-- Pie interno de la tarjeta -->
                        <div class="mt-6 pt-4 border-t border-slate-800/80 text-center">
                            <p class="text-[9px] font-semibold uppercase tracking-widest text-slate-400">
                                THE GAME &nbsp;|&nbsp; EVENTOS DEPORTIVOS &nbsp;|&nbsp; SANTA CRUZ - BOLIVIA
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Barra Inferior de Créditos -->
        <footer class="relative z-10 px-6 lg:px-16 py-4 border-t border-white/10 bg-black/30 backdrop-blur-xs flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-300">
            <span>&copy; {{ date('Y') }} THE GAME - Todos los derechos reservados.</span>
            <span>Desarrollado por: <strong class="font-bold text-white uppercase tracking-wide">ERICK FERNANDO MORALES GIL</strong></span>
        </footer>
    </div>
</x-guest-layout>
