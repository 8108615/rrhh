<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-clock text-amber-400"></i>
            <span>Control Diario de Asistencia</span>
        </h1>
    </x-slot>

    <!-- Reloj / Marcado Rápido Personal -->
    @if($miEmpleado)
        <div class="mb-6 bg-gradient-to-r from-[#1e2538] to-[#232f54] border border-amber-500/30 rounded-xl p-5 shadow-lg flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-white uppercase">Marcado Rápido · {{ $miEmpleado->nombre_completo }}</h3>
                <p class="text-xs text-slate-300 mt-1">
                    Hoy {{ now()->format('d/m/Y') }} ·
                    Entrada: <strong class="text-emerald-400">{{ $miAsistenciaHoy?->hora_entrada ?? 'Sin marcar' }}</strong> |
                    Salida: <strong class="text-sky-400">{{ $miAsistenciaHoy?->hora_salida ?? 'Sin marcar' }}</strong>
                </p>
            </div>
            <form action="{{ route('asistencias.marcar') }}" method="POST">
                @csrf
                @if(!$miAsistenciaHoy)
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold rounded-lg shadow-lg">
                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Marcar Entrada Ahora
                    </button>
                @elseif(!$miAsistenciaHoy->hora_salida)
                    <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-500 text-white text-sm font-bold rounded-lg shadow-lg">
                        <i class="fa-solid fa-right-from-bracket mr-1.5"></i> Marcar Salida Ahora
                    </button>
                @else
                    <span class="px-4 py-2 bg-slate-700/80 text-emerald-300 text-xs font-semibold rounded-lg">
                        <i class="fa-solid fa-check-double mr-1"></i> Jornada Completada
                    </span>
                @endif
            </form>
        </div>
    @endif

    <div x-data="{ modalOpen: false }" class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <!-- Filtros y Botón Registro Manual -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('asistencias.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <input type="date" name="fecha" value="{{ $fecha }}" onchange="this.form.submit()"
                       class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-white py-2 px-3">

                <div class="relative w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar empleado..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200">
                </div>
            </form>

            @can('asistencia.ver')
                <button @click="modalOpen = true" type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    <span>Registrar Asistencia</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Empleado</th>
                        <th class="py-3.5 px-4">Fecha</th>
                        <th class="py-3.5 px-4 text-center">Entrada</th>
                        <th class="py-3.5 px-4 text-center">Salida</th>
                        <th class="py-3.5 px-4 text-center">Atraso</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($asistencias as $asis)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-white">{{ $asis->empleado->nombre_completo }}</p>
                                <p class="text-xs text-slate-400">{{ $asis->empleado->cargo->nombre }} · {{ $asis->empleado->sucursal->nombre }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300">{{ $asis->fecha->format('d/m/Y') }}</td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-emerald-400">{{ $asis->hora_entrada ?? '--:--' }}</td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-sky-400">{{ $asis->hora_salida ?? '--:--' }}</td>
                            <td class="py-3.5 px-4 text-center text-xs">
                                @if($asis->minutos_atraso > 0)
                                    <span class="text-amber-400 font-semibold">{{ $asis->minutos_atraso }} min</span>
                                @else
                                    <span class="text-slate-500">0 min</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $colors = [
                                        'Presente'    => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                        'Atraso'      => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                        'Falta'       => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                                        'Vacación'    => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                                        'Baja Médica' => 'bg-purple-500/15 text-purple-400 border-purple-500/30',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $colors[$asis->estado] ?? '' }}">
                                    {{ $asis->estado }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @can('asistencia.ver')
                                    <form action="{{ route('asistencias.destroy', $asis) }}" method="POST" class="inline form-eliminar">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No hay marcaciones registradas para esta fecha.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($asistencias->hasPages())
            <div class="p-4 border-t border-slate-700/60">{{ $asistencias->links() }}</div>
        @endif

        <!-- Modal Registro Manual -->
        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false" class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase">Registro Manual de Asistencia</h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="{{ route('asistencias.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Empleado *</label>
                        <select name="empleado_id" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="">-- Seleccione Empleado --</option>
                            @foreach($empleados as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->codigo }} - {{ $emp->nombre_completo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha *</label>
                            <input type="date" name="fecha" value="{{ $fecha }}" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado *</label>
                            <select name="estado" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                                @foreach(['Presente', 'Atraso', 'Falta', 'Vacación', 'Baja Médica'] as $est)
                                    <option value="{{ $est }}">{{ $est }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Hora Entrada</label>
                            <input type="time" name="hora_entrada" value="08:30" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Hora Salida</label>
                            <input type="time" name="hora_salida" value="18:30" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Observación</label>
                        <input type="text" name="observacion" placeholder="Ej: Permiso médico matutino" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold rounded-lg">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar marcación?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((r) => { if (r.isConfirmed) this.submit(); });
            });
        });
    </script>
    @endpush
</x-app-layout>
