<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-chart-line text-indigo-400"></i>
            <span>Panel General de Control</span>
        </h1>
    </x-slot>

    <!-- 1. Tarjetas KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <!-- Personal Activo -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-emerald-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Personal Activo</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $personalActivo }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-id-badge"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-emerald-400"><i class="fa-solid fa-clock mr-1"></i> {{ $asistenciasHoy }} marcaciones hoy</span>
                <a href="{{ route('empleados.index') }}" class="text-slate-400 hover:text-white">Ver <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
        </div>

        <!-- Permisos / Vacaciones Pendientes -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-amber-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Solicitudes Pendientes</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $permisosPend }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-amber-400">Vacaciones y permisos</span>
                <a href="{{ route('permisos.index') }}" class="text-slate-400 hover:text-white">Revisar <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
        </div>

        <!-- Usuarios del Sistema -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-indigo-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Usuarios del Sistema</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $totalUsuarios }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-indigo-400"><i class="fa-solid fa-circle-check mr-1"></i> Acceso controlado</span>
                <a href="{{ route('users.index') }}" class="text-slate-400 hover:text-white">Gestionar <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
        </div>

        <!-- Roles y Permisos -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-5 shadow-lg hover:border-sky-500/50 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Roles Spatie</p>
                    <h3 class="text-2xl font-bold text-white mt-1">{{ $totalRoles }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="text-sky-400"><i class="fa-solid fa-key mr-1"></i> {{ $totalPermisos }} permisos activos</span>
                <a href="{{ route('roles.index') }}" class="text-slate-400 hover:text-white">Matriz <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
        </div>
    </div>

    <!-- 2. Sección de Gráficos Analíticos -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Gráfico de Barras: Evolución Salarial (2 columnas) -->
        <div class="lg:col-span-2 bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Evolución de Planillas Mensuales (Bs)</h3>
                    <p class="text-xs text-slate-400">Comparativa entre Total Ganado y Líquido Pagable</p>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30">
                    Nómina SCZ
                </span>
            </div>
            <div class="h-64">
                <canvas id="chartPlanillas"></canvas>
            </div>
        </div>

        <!-- Gráfico de Dona: Personal por Departamento (1 columna) -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <div class="mb-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Personal por Área</h3>
                <p class="text-xs text-slate-400">Distribución departamental activa</p>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="chartDepartamentos"></canvas>
            </div>
        </div>
    </div>

    <!-- 3. Widgets Operativos: Solicitudes Pendientes y Cumpleaños del Mes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Solicitudes Pendientes -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-700/60">
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 flex items-center gap-2">
                    <i class="fa-solid fa-hourglass-half"></i>
                    <span>Solicitudes por Aprobar</span>
                </h3>
                <a href="{{ route('permisos.index') }}" class="text-xs text-indigo-400 hover:underline">Ver todas</a>
            </div>

            <div class="space-y-3">
                @forelse($solicitudesRecientes as $sol)
                    <div class="p-3 bg-[#151a28]/80 border border-slate-700/50 rounded-lg flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $sol->empleado->nombre_completo }}</p>
                            <p class="text-xs text-slate-400">
                                <span class="text-sky-400">{{ $sol->tipo }}</span> · {{ $sol->dias_solicitados }} día(s) ({{ $sol->fecha_inicio->format('d/m') }})
                            </p>
                        </div>
                        <a href="{{ route('permisos.index') }}" class="px-3 py-1.5 bg-amber-500/20 text-amber-300 hover:bg-amber-500 hover:text-white text-xs font-semibold rounded-lg transition-colors">
                            Revisar
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">No hay solicitudes pendientes de revisión.</p>
                @endforelse
            </div>
        </div>

        <!-- Cumpleaños del Mes -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-700/60">
                <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 flex items-center gap-2">
                    <i class="fa-solid fa-cake-candles"></i>
                    <span>Cumpleaños de {{ ucfirst(now()->translatedFormat('F')) }}</span>
                </h3>
                <span class="text-xs text-slate-400">Equipo Santa Cruz</span>
            </div>

            <div class="space-y-3">
                @forelse($cumpleanosMes as $empCumple)
                    <div class="p-3 bg-[#151a28]/80 border border-slate-700/50 rounded-lg flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ $empCumple->foto_url }}" alt="{{ $empCumple->nombre_completo }}"
                                 class="w-9 h-9 rounded-full object-cover border border-emerald-500/40">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $empCumple->nombre_completo }}</p>
                                <p class="text-xs text-slate-400">{{ $empCumple->cargo->nombre }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                            {{ $empCumple->fecha_nacimiento->format('d / m') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">No hay cumpleaños registrados en este mes.</p>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Gráfico de Barras: Planillas
            const ctxPlanillas = document.getElementById('chartPlanillas');
            if (ctxPlanillas) {
                new Chart(ctxPlanillas, {
                    type: 'bar',
                    data: {
                        labels: @json($labelsPlanillas),
                        datasets: [
                            {
                                label: 'Total Ganado (Bs)',
                                data: @json($ganadoPlanillas),
                                backgroundColor: 'rgba(99, 102, 241, 0.75)',
                                borderColor: '#6366f1',
                                borderWidth: 1,
                                borderRadius: 6
                            },
                            {
                                label: 'Líquido Pagable (Bs)',
                                data: @json($liquidoPlanillas),
                                backgroundColor: 'rgba(16, 185, 129, 0.75)',
                                borderColor: '#10b981',
                                borderWidth: 1,
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { labels: { color: '#cbd5e1', font: { size: 11 } } }
                        },
                        scales: {
                            x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148, 163, 184, 0.1)' } },
                            y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148, 163, 184, 0.1)' } }
                        }
                    }
                });
            }

            // 2. Gráfico de Dona: Departamentos
            const ctxDeptos = document.getElementById('chartDepartamentos');
            if (ctxDeptos) {
                new Chart(ctxDeptos, {
                    type: 'doughnut',
                    data: {
                        labels: @json($labelsDeptos),
                        datasets: [{
                            data: @json($valoresDeptos),
                            backgroundColor: ['#6366f1', '#10b981', '#0ea5e9', '#f59e0b', '#ec4899', '#8b5cf6'],
                            borderColor: '#1e2538',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { position: 'bottom', labels: { color: '#cbd5e1', font: { size: 11 } } }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
