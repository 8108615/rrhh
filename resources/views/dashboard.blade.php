<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-chart-line text-indigo-400"></i>
            <span>Panel General de Control</span>
        </h1>
    </x-slot>

    <!-- Tarjetas KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <!-- Usuarios Activos -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-indigo-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Usuarios del Sistema</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ \App\Models\User::count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-emerald-400">
                <i class="fa-solid fa-circle-check mr-1.5"></i>
                <span>Control de acceso activo</span>
            </div>
        </div>

        <!-- Roles Configurados -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-sky-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Roles Spatie</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ \Spatie\Permission\Models\Role::count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-sky-400">
                <i class="fa-solid fa-key mr-1.5"></i>
                <span>{{ \Spatie\Permission\Models\Permission::count() }} permisos registrados</span>
            </div>
        </div>

        <!-- Empleados Activos -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-emerald-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Personal Activo</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ \App\Models\Empleado::where('estado', 'Activo')->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-id-badge"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-slate-400">
                <span>Sede Santa Cruz de la Sierra</span>
            </div>
        </div>

        <!-- Solicitudes Pendientes -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-amber-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Permisos / Vacaciones</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ \App\Models\Permiso::where('estado', 'Pendiente')->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-amber-400">
                <span>Pendientes de revisión</span>
            </div>
        </div>
    </div>

    <!-- Banner de Bienvenida -->
    <div class="bg-gradient-to-r from-[#1e2538] to-[#232f54] border border-indigo-500/30 rounded-xl p-6 shadow-lg flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-white">
                ¡Hola, {{ Auth::user()->name }}!
            </h2>
            <p class="text-sm text-slate-300 mt-1">
                Has iniciado sesión con el rol <span class="text-indigo-300 font-semibold">{{ Auth::user()->getRoleNames()->first() }}</span>. Desde el menú lateral izquierdo puedes administrar usuarios, permisos y la estructura de Recursos Humanos.
            </p>
        </div>
        <div class="flex gap-3 shrink-0">
            <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-lg shadow transition-colors">
                <i class="fa-solid fa-camera mr-1.5"></i> Actualizar mi Foto
            </a>
        </div>
    </div>
</x-app-layout>
