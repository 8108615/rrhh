<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-table-list text-purple-400"></i>
            <span>Planilla de Sueldos · {{ $planilla->nombre_mes }} {{ $planilla->anio }}</span>
        </h1>
    </x-slot>

    <div x-data="{
            editModal: false,
            actionUrl: '',
            empleadoNombre: '',
            haberReferencial: 0,
            form: {
                dias_trabajados: 30,
                otros_bonos: 0,
                otros_descuentos: 0
            },
            openEdit(det, nombreEmpleado, haberBaseEmpleado) {
                this.empleadoNombre = nombreEmpleado;
                this.haberReferencial = haberBaseEmpleado;
                this.actionUrl = '/admin/planillas/detalle/' + det.id;
                this.form = {
                    dias_trabajados: det.dias_trabajados,
                    otros_bonos: det.otros_bonos,
                    otros_descuentos: det.otros_descuentos
                };
                this.editModal = true;
            }
         }"
         class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">

        <!-- Cabecera y Acciones -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('planillas.show', $planilla) }}" class="flex items-center gap-2">
                <div class="relative w-72">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Buscar empleado en planilla..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200">
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('planillas.exportar', $planilla) }}"
                   class="px-4 py-2 bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold rounded-lg shadow transition-colors">
                    <i class="fa-solid fa-file-excel mr-1.5"></i> Exportar Excel / Banco
                </a>

                <a href="{{ route('planillas.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-semibold rounded-lg">
                    Volver
                </a>

                @if($planilla->estado === 'Borrador')
                    @can('planillas.aprobar')
                        <form action="{{ route('planillas.aprobar', $planilla) }}" method="POST" class="inline form-aprobar">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-lg shadow-lg">
                                <i class="fa-solid fa-check-double mr-1.5"></i> Aprobar Planilla Oficial
                            </button>
                        </form>
                    @endcan
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-xs font-bold">
                        <i class="fa-solid fa-lock mr-1"></i> Planilla Aprobada
                    </span>
                @endif
            </div>
        </div>

        <!-- Tabla Salarial -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-4">Empleado</th>
                        <th class="py-3.5 px-3 text-center">Días</th>
                        <th class="py-3.5 px-3 text-right">Haber Básico</th>
                        <th class="py-3.5 px-3 text-right">Bono Antig.</th>
                        <th class="py-3.5 px-3 text-right">Otros Bonos</th>
                        <th class="py-3.5 px-3 text-right">Total Ganado</th>
                        <th class="py-3.5 px-3 text-right">Gestora (12.71%)</th>
                        <th class="py-3.5 px-3 text-right">Otros Desc.</th>
                        <th class="py-3.5 px-3 text-right">Líquido Pagable</th>
                        <th class="py-3.5 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($detalles as $det)
                        <tr class="hover:bg-slate-800/40">
                            <td class="py-3 px-4">
                                <p class="font-semibold text-white">{{ $det->empleado->nombre_completo }}</p>
                                <p class="text-[11px] text-slate-400">{{ $det->empleado->ci }} {{ $det->empleado->expedido }} · {{ $det->empleado->cargo->nombre }}</p>
                            </td>
                            <td class="py-3 px-3 text-center text-slate-300">{{ $det->dias_trabajados }}</td>
                            <td class="py-3 px-3 text-right font-mono text-slate-200">{{ number_format($det->haber_basico, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-sky-400">{{ number_format($det->bono_antiguedad, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-amber-300">{{ number_format($det->otros_bonos, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono font-bold text-white">{{ number_format($det->total_ganado, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-rose-400">-{{ number_format($det->aporte_gestora, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-rose-300">-{{ number_format($det->otros_descuentos, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono font-bold text-emerald-400">Bs {{ number_format($det->liquido_pagable, 2) }}</td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($planilla->estado === 'Borrador')
                                        @can('planillas.generar')
                                            <button type="button"
                                                    @click="openEdit({{ $det->toJson() }}, '{{ addslashes($det->empleado->nombre_completo) }}', {{ $det->empleado->haber_basico }})"
                                                    class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors"
                                                    title="Ajustar Días, Bonos o Descuentos">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                        @endcan
                                    @endif

                                    <a href="{{ route('planillas.boleta', $det) }}" target="_blank"
                                       class="p-2 rounded-lg bg-purple-500/15 text-purple-400 hover:bg-purple-600 hover:text-white transition-colors"
                                       title="Imprimir Boleta de Pago">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-[#151a28] font-bold text-white border-t-2 border-slate-600">
                        <td colspan="5" class="py-3.5 px-4 text-right uppercase">Totales Planilla (Bs):</td>
                        <td class="py-3.5 px-3 text-right font-mono">{{ number_format($planilla->total_ganado_general, 2) }}</td>
                        <td colspan="2" class="py-3.5 px-3 text-right font-mono text-rose-400">-{{ number_format($planilla->total_descuentos_general, 2) }}</td>
                        <td class="py-3.5 px-3 text-right font-mono text-emerald-400">Bs {{ number_format($planilla->total_liquido_general, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Modal Ajustar Detalle Salarial -->
        <div x-show="editModal" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="editModal = false"
                 class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-md p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase">Ajuste Salarial Individual</h3>
                        <p class="text-xs text-sky-400 mt-0.5" x-text="empleadoNombre"></p>
                    </div>
                    <button @click="editModal = false" class="text-slate-400 hover:text-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form :action="actionUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="p-3 bg-[#151a28] rounded-lg border border-slate-700/60 text-xs text-slate-300 flex justify-between">
                        <span>Haber Básico Contrato (30 días):</span>
                        <span class="font-mono font-bold text-emerald-400" x-text="'Bs ' + Number(haberReferencial).toFixed(2)"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Días Trabajados (1 - 30) *</label>
                        <input type="number" name="dias_trabajados" min="1" max="30" x-model="form.dias_trabajados" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Otros Bonos (Bs)</label>
                            <input type="number" step="0.01" min="0" name="otros_bonos" x-model="form.otros_bonos" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-amber-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Otros Descuentos (Bs)</label>
                            <input type="number" step="0.01" min="0" name="otros_descuentos" x-model="form.otros_descuentos" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-rose-400">
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400">
                        El sistema recalculará automáticamente el haber proporcional, el 12.71% de Gestora Pública y los totales generales.
                    </p>

                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold rounded-lg">Recalcular y Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-aprobar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Aprobar oficialmente esta planilla?',
                    text: 'Una vez aprobada no podrá modificarse y se habilitarán las boletas de pago.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, aprobar planilla',
                    cancelButtonText: 'Cancelar'
                }).then((r) => { if (r.isConfirmed) this.submit(); });
            });
        });
    </script>
    @endpush
</x-app-layout>
