<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-id-card-clip text-emerald-400"></i>
            <span>Directorio y Expedientes de Empleados</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <!-- Barra de filtros, búsqueda y botón nuevo -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('empleados.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <select name="sucursal_id" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    <option value="">Todas las Sucursales</option>
                    @foreach($sucursales as $suc)
                        <option value="{{ $suc->id }}" {{ $sucursalId == $suc->id ? 'selected' : '' }}>{{ $suc->nombre }}</option>
                    @endforeach
                </select>

                <select name="estado" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                    <option value="">Todos los Estados</option>
                    @foreach(['Activo', 'Vacaciones', 'Baja Médica', 'Retirado'] as $est)
                        <option value="{{ $est }}" {{ $estado == $est ? 'selected' : '' }}>{{ $est }}</option>
                    @endforeach
                </select>

                <div class="relative flex-1 min-w-[200px] sm:max-w-xs">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Buscar nombre, CI o código..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200 placeholder-slate-500">
                </div>

                @if($search || $sucursalId || $estado)
                    <a href="{{ route('empleados.index') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-xs" title="Limpiar filtros">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            @can('empleados.crear')
                <a href="{{ route('empleados.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-emerald-600/25 transition-all shrink-0">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Nuevo Empleado</span>
                </a>
            @endcan
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Empleado</th>
                        <th class="py-3.5 px-4">CI / Expedido</th>
                        <th class="py-3.5 px-4">Cargo / Sucursal</th>
                        <th class="py-3.5 px-4">Contrato / Ingreso</th>
                        <th class="py-3.5 px-4 text-right">Haber Básico</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($empleados as $emp)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $emp->foto_url }}" alt="{{ $emp->nombre_completo }}"
                                         class="w-10 h-10 rounded-full object-cover border border-emerald-500/40 shrink-0">
                                    <div>
                                        <span class="text-[10px] font-mono font-bold text-emerald-400">{{ $emp->codigo }}</span>
                                        <p class="font-semibold text-white">{{ $emp->nombre_completo }}</p>
                                        <p class="text-xs text-slate-400">{{ $emp->telefono ?? 'Sin teléfono' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-300 font-medium text-xs">
                                {{ $emp->ci }} <span class="text-slate-400">{{ $emp->expedido }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-semibold text-sky-300">{{ $emp->cargo->nombre }}</p>
                                <p class="text-xs text-slate-400">{{ $emp->sucursal->nombre }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs text-slate-200">{{ $emp->tipo_contrato }}</p>
                                <p class="text-[11px] text-slate-500">Ing: {{ $emp->fecha_ingreso->format('d/m/Y') }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs font-semibold text-emerald-400">
                                Bs {{ number_format($emp->haber_basico, 2, '.', ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $badgeColors = [
                                        'Activo'      => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                        'Vacaciones'  => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                                        'Baja Médica' => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                        'Retirado'    => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $badgeColors[$emp->estado] ?? '' }}">
                                    {{ $emp->estado }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('empleados.show', $emp) }}"
                                       class="p-2 rounded-lg bg-indigo-500/15 text-indigo-400 hover:bg-indigo-500 hover:text-white transition-colors"
                                       title="Ver Ficha / Expediente">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    @can('empleados.editar')
                                        <a href="{{ route('empleados.edit', $emp) }}"
                                           class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors"
                                           title="Editar Expediente">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan

                                    @can('empleados.eliminar')
                                        <form action="{{ route('empleados.destroy', $emp) }}" method="POST" class="inline form-eliminar">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors"
                                                    title="Eliminar">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No se encontraron empleados registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($empleados->hasPages())
            <div class="p-4 border-t border-slate-700/60">
                {{ $empleados->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar expediente del empleado?',
                    text: 'Se eliminarán los datos y la fotografía del empleado.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => { if (result.isConfirmed) this.submit(); });
            });
        });
    </script>
    @endpush
</x-app-layout>
