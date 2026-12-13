<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-file-signature text-rose-400"></i>
            <span>Finiquitos y Liquidación de Beneficios Sociales</span>
        </h1>
    </x-slot>

    <div x-data="{
            modalOpen: false,
            salarios: {{ $empleadosActivos->pluck('haber_basico', 'id')->toJson() }},
            sueldoPromedio: '0.00',
            setSueldo(empId) {
                if (this.salarios[empId]) this.sueldoPromedio = this.salarios[empId];
            }
         }"
         class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">

        <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('finiquitos.index') }}" class="relative w-full sm:w-80">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar empleado..."
                       class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200">
            </form>

            @can('planillas.generar')
                <button @click="modalOpen = true" type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-calculator"></i>
                    <span>Calcular Nuevo Finiquito</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 uppercase border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Empleado</th>
                        <th class="py-3.5 px-4">Motivo / Fecha Retiro</th>
                        <th class="py-3.5 px-4 text-center">Tiempo Servicio</th>
                        <th class="py-3.5 px-4 text-right">Líquido Finiquito</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($finiquitos as $fin)
                        <tr class="hover:bg-slate-800/40">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-white text-sm">{{ $fin->empleado->nombre_completo }}</p>
                                <p class="text-slate-400">{{ $fin->empleado->ci }} {{ $fin->empleado->expedido }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-amber-300">{{ $fin->motivo_retiro }}</p>
                                <p class="text-slate-400">{{ $fin->fecha_retiro->format('d/m/Y') }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center text-slate-200">
                                {{ $fin->anios_servicio }}a, {{ $fin->meses_servicio }}m, {{ $fin->dias_servicio }}d
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400 text-sm">
                                Bs {{ number_format($fin->total_liquido_finiquito, 2, '.', ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full font-semibold border {{ $fin->estado === 'Pagado / Cerrado' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border-amber-500/30' }}">
                                    {{ $fin->estado }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('finiquitos.documento', $fin) }}" target="_blank"
                                       class="p-2 rounded-lg bg-indigo-500/15 text-indigo-400 hover:bg-indigo-600 hover:text-white"
                                       title="Imprimir Finiquito">
                                        <i class="fa-solid fa-print"></i>
                                    </a>

                                    @if($fin->estado === 'Borrador')
                                        @can('planillas.aprobar')
                                            <form action="{{ route('finiquitos.cerrar', $fin) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="p-2 rounded-lg bg-emerald-500/15 text-emerald-400 hover:bg-emerald-500 hover:text-white" title="Cerrar y Retirar Empleado">
                                                    <i class="fa-solid fa-check-double"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No hay finiquitos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Modal Calcular Finiquito -->
        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false" class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase">Calculadora de Finiquito (Bolivia)</h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="{{ route('finiquitos.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Empleado *</label>
                        <select name="empleado_id" required @change="setSueldo($event.target.value)"
                                class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="">-- Seleccione Empleado --</option>
                            @foreach($empleadosActivos as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->codigo }} - {{ $emp->nombre_completo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha de Retiro *</label>
                            <input type="date" name="fecha_retiro" value="{{ date('Y-m-d') }}" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Motivo de Retiro *</label>
                            <select name="motivo_retiro" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                                <option value="Renuncia Voluntaria">Renuncia Voluntaria</option>
                                <option value="Retiro Forzoso">Retiro Forzoso (Con Desahucio)</option>
                                <option value="Conclusión de Contrato">Conclusión de Contrato</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Sueldo Promedio (Bs) *</label>
                            <input type="number" step="0.01" name="sueldo_promedio" x-model="sueldoPromedio" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Días Vacación Pendiente *</label>
                            <input type="number" name="dias_vacacion_pendiente" value="0" min="0" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Otros Ingresos (Bs)</label>
                            <input type="number" step="0.01" name="otros_ingresos" value="0" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Deducciones / Anticipos (Bs)</label>
                            <input type="number" step="0.01" name="deducciones" value="0" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold rounded-lg">Calcular Liquidación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
