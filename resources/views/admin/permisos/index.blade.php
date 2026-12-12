<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-umbrella-beach text-amber-400"></i>
            <span>Vacaciones, Bajas Médicas y Permisos</span>
        </h1>
    </x-slot>

    <div x-data="{ modalOpen: false }" class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <!-- Filtros y Botón Solicitar -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('permisos.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <select name="estado" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    <option value="">Todos los Estados</option>
                    @foreach(['Pendiente', 'Aprobado', 'Rechazado'] as $est)
                        <option value="{{ $est }}" {{ $estado == $est ? 'selected' : '' }}>{{ $est }}</option>
                    @endforeach
                </select>

                <div class="relative w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar empleado..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200">
                </div>
            </form>

            <button @click="modalOpen = true" type="button"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                <i class="fa-solid fa-file-circle-plus"></i>
                <span>Nueva Solicitud</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Empleado</th>
                        <th class="py-3.5 px-4">Tipo de Permiso</th>
                        <th class="py-3.5 px-4">Periodo</th>
                        <th class="py-3.5 px-4 text-center">Días</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($permisos as $perm)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-white">{{ $perm->empleado->nombre_completo }}</p>
                                <p class="text-[11px] text-slate-400">
                                    Antigüedad: {{ $perm->empleado->anios_antiguedad }} año(s) · Derecho: {{ $perm->empleado->dias_vacacion_anual }} días/año
                                </p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-semibold text-sky-300">{{ $perm->tipo }}</p>
                                <p class="text-xs text-slate-400 truncate max-w-xs">{{ $perm->motivo }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300">
                                {{ $perm->fecha_inicio->format('d/m/Y') }} al {{ $perm->fecha_fin->format('d/m/Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-white">{{ $perm->dias_solicitados }}</td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $badges = [
                                        'Pendiente' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                        'Aprobado'  => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                        'Rechazado' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $badges[$perm->estado] ?? '' }}">
                                    {{ $perm->estado }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($perm->respaldo_archivo)
                                        <a href="{{ asset('storage/' . $perm->respaldo_archivo) }}" target="_blank"
                                           class="p-2 rounded-lg bg-indigo-500/15 text-indigo-400 hover:bg-indigo-500 hover:text-white"
                                           title="Ver Respaldo">
                                            <i class="fa-solid fa-paperclip"></i>
                                        </a>
                                    @endif

                                    @can('asistencia.aprobar_permisos')
                                        @if($perm->estado === 'Pendiente')
                                            <form action="{{ route('permisos.resolver', $perm) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="estado" value="Aprobado">
                                                <button type="submit" class="p-2 rounded-lg bg-emerald-500/15 text-emerald-400 hover:bg-emerald-500 hover:text-white" title="Aprobar">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('permisos.resolver', $perm) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="estado" value="Rechazado">
                                                <button type="submit" class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white" title="Rechazar">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No hay solicitudes registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permisos->hasPages())
            <div class="p-4 border-t border-slate-700/60">{{ $permisos->links() }}</div>
        @endif

        <!-- Modal Nueva Solicitud -->
        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false" class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase">Nueva Solicitud de Vacación / Permiso</h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="{{ route('permisos.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Empleado *</label>
                        <select name="empleado_id" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            @if(Auth::user()->can('asistencia.ver'))
                                <option value="">-- Seleccione Empleado --</option>
                                @foreach($empleados as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->codigo }} - {{ $emp->nombre_completo }}</option>
                                @endforeach
                            @elseif(Auth::user()->empleado)
                                <option value="{{ Auth::user()->empleado->id }}">{{ Auth::user()->empleado->nombre_completo }}</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Tipo de Solicitud *</label>
                        <select name="tipo" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="Vacación Anual">Vacación Anual</option>
                            <option value="Baja Médica (CNS)">Baja Médica (CNS)</option>
                            <option value="Permiso Personal">Permiso Personal</option>
                            <option value="Licencia Especial">Licencia Especial (Matrimonio / Duelo / Paternidad)</option>
                            <option value="Sin Goce de Haber">Sin Goce de Haber</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha Inicio *</label>
                            <input type="date" name="fecha_inicio" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha Fin *</label>
                            <input type="date" name="fecha_fin" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Motivo / Justificación *</label>
                        <textarea name="motivo" rows="2" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Documento de Respaldo (PDF/Imagen, opcional)</label>
                        <input type="file" name="respaldo_archivo" accept=".pdf,image/*" class="w-full text-xs text-slate-300">
                    </div>

                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg">Enviar Solicitud</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
