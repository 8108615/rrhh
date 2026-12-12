<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-table-list text-purple-400"></i>
            <span>Planilla de Sueldos · {{ $planilla->nombre_mes }} {{ $planilla->anio }}</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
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
                        <th class="py-3.5 px-4 text-right">Boleta</th>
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
                            <td class="py-3 px-3 text-right font-mono text-slate-300">{{ number_format($det->otros_bonos, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono font-bold text-white">{{ number_format($det->total_ganado, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-rose-400">-{{ number_format($det->aporte_gestora, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono text-rose-300">-{{ number_format($det->otros_descuentos, 2) }}</td>
                            <td class="py-3 px-3 text-right font-mono font-bold text-emerald-400">Bs {{ number_format($det->liquido_pagable, 2) }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('planillas.boleta', $det) }}" target="_blank"
                                   class="p-2 rounded-lg bg-purple-500/15 text-purple-400 hover:bg-purple-600 hover:text-white transition-colors"
                                   title="Imprimir Boleta de Pago">
                                    <i class="fa-solid fa-print"></i>
                                </a>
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
