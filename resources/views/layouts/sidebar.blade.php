<!-- Overlay móvil -->
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden"
     style="display: none;">
</div>

<!-- Sidebar Izquierdo -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-30 w-64 bg-[#1e2538] border-r border-slate-700/60 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col justify-between overflow-y-auto">

    <div>
        <!-- Tarjeta de Perfil del Usuario (Estilo Qovex) -->
        <div class="px-6 py-6 text-center border-b border-slate-700/50 bg-[#1a2030]/60">
            <div class="relative inline-block">
                <img src="{{ Auth::user()->avatar_url }}"
                     alt="{{ Auth::user()->name }}"
                     class="w-20 h-20 rounded-full object-cover mx-auto border-2 border-indigo-500 shadow-lg shadow-indigo-500/20">
                <span class="absolute bottom-1 right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-[#1e2538] rounded-full" title="En línea"></span>
            </div>
            <h3 class="mt-3 text-sm font-semibold text-white truncate">
                {{ Auth::user()->name }}
            </h3>
            <span class="inline-block mt-1 px-2.5 py-0.5 text-[11px] font-medium tracking-wider uppercase rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                {{ Auth::user()->getRoleNames()->first() ?? 'SIN ROL' }}
            </span>
        </div>

        <!-- Menú de Navegación -->
        <nav class="px-3 py-4 space-y-1 text-sm">
            <p class="px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Principal
            </p>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <!-- SECCIÓN SEGURIDAD (Usuarios y Roles) -->
            @canany(['usuarios.ver', 'roles.ver'])
                <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Seguridad y Accesos
                </p>

                <div x-data="{ open: {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-shield-halved w-5 text-center text-indigo-400"></i>
                            <span class="font-medium">Administración</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="open" x-collapse class="mt-1 pl-9 pr-2 space-y-1">
                        @can('usuarios.ver')
                            <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}"
                               class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('users.*') ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                                <i class="fa-solid fa-users-gear mr-2"></i> Usuarios
                            </a>
                        @endcan

                        @can('roles.ver')
                            <a href="{{ Route::has('roles.index') ? route('roles.index') : '#' }}"
                               class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('roles.*') ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                                <i class="fa-solid fa-user-lock mr-2"></i> Roles y Permisos
                            </a>
                        @endcan
                    </div>
                </div>
            @endcanany

            <!-- SECCIÓN ORGANIZACIÓN Y TALENTO -->
            <p class="px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Gestión de Talento (SCZ)
            </p>

            @can('empresa.ver')
                <div x-data="{ open: {{ request()->routeIs('sucursales.*') || request()->routeIs('departamentos.*') || request()->routeIs('cargos.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-building w-5 text-center text-sky-400"></i>
                            <span class="font-medium">Estructura Empresa</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="mt-1 pl-9 pr-2 space-y-1">
                        <a href="{{ route('sucursales.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('sucursales.*') ? 'text-sky-400 bg-sky-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-map-location-dot mr-2"></i> Sucursales
                        </a>
                        <a href="{{ route('departamentos.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('departamentos.*') ? 'text-sky-400 bg-sky-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-sitemap mr-2"></i> Departamentos
                        </a>
                        <a href="{{ route('cargos.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('cargos.*') ? 'text-sky-400 bg-sky-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-briefcase mr-2"></i> Cargos
                        </a>
                    </div>
                </div>
            @endcan

            @can('empleados.ver')
                <a href="{{ route('empleados.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('empleados.*') ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                    <i class="fa-solid fa-id-card-clip w-5 text-center text-emerald-400"></i>
                    <span class="font-medium">Empleados</span>
                </a>
            @endcan

            @canany(['asistencia.ver', 'asistencia.registrar'])
                <div x-data="{ open: {{ request()->routeIs('asistencias.*') || request()->routeIs('permisos.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-calendar-check w-5 text-center text-amber-400"></i>
                            <span class="font-medium">Tiempo y Asistencia</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="mt-1 pl-9 pr-2 space-y-1">
                        <a href="{{ route('asistencias.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('asistencias.*') ? 'text-amber-400 bg-amber-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-clock mr-2"></i> Control Asistencia
                        </a>
                        <a href="{{ route('permisos.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('permisos.*') ? 'text-amber-400 bg-amber-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-umbrella-beach mr-2"></i> Vacaciones y Permisos
                        </a>
                    </div>
                </div>
            @endcanany

            @canany(['planillas.ver', 'boletas.ver_propias'])
                <div x-data="{ open: {{ request()->routeIs('planillas.*') || request()->routeIs('aguinaldos.*') || request()->routeIs('finiquitos.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" type="button"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-purple-400"></i>
                            <span class="font-medium">Nómina y Beneficios</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="mt-1 pl-9 pr-2 space-y-1">
                        <a href="{{ route('planillas.index') }}"
                           class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('planillas.*') ? 'text-purple-400 bg-purple-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <i class="fa-solid fa-money-check-dollar mr-2"></i> Planillas Mensuales
                        </a>
                        @can('planillas.ver')
                            <a href="{{ route('aguinaldos.index') }}"
                               class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('aguinaldos.*') ? 'text-purple-400 bg-purple-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                                <i class="fa-solid fa-gift mr-2"></i> Aguinaldo Navidad
                            </a>
                            <a href="{{ route('finiquitos.index') }}"
                               class="block px-3 py-2 rounded-md text-xs font-medium transition-colors {{ request()->routeIs('finiquitos.*') ? 'text-purple-400 bg-purple-500/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                                <i class="fa-solid fa-file-signature mr-2"></i> Finiquitos
                            </a>
                        @endcan
                    </div>
                </div>
            @endcanany
        </nav>
    </div>

    <!-- Pie del Sidebar -->
    <div class="p-4 border-t border-slate-700/50 text-center text-[11px] text-slate-500">
        <p class="font-semibold text-slate-400">RRHH THEGAME v1.0</p>
        <p>Santa Cruz de la Sierra - Bolivia</p>
    </div>
</aside>
