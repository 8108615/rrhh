<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-file-invoice-dollar text-purple-400"></i>
            <span>Planillas de Sueldos y Boletas de Pago</span>
        </h1>
    </x-slot>

    <!-- Mis Boletas de Pago (Si el usuario tiene expediente vinculado) -->
    @if($misBoletas->isNotEmpty())
        <div class="mb-6 bg-[#1e2538] border border-purple-500/30 rounded-xl p-5 shadow-lg">
            <h3 class="text-xs font-bold uppercase tracking-wider text-purple-300 mb-3">
                <i class="fa-solid fa-receipt mr-1.5"></i> Mis Boletas de Pago Disponibles
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($misBoletas as $bol)
                    <a href="{{ route('planillas.boleta', $bol) }}" target="_blank"
                       class="p-3.5 bg-[#151a28] hover:bg-purple-600/20 border border-slate-700 hover:border-purple-500/50 rounded-lg flex items-center justify-between transition-all">
                        <div>
                            <p class="text-sm font-bold text-white">{{ $bol->planilla->nombre_mes }} {{ $bol->planilla->anio }}</p>
                            <p class="text-xs text-emerald-400 font-mono">Líquido: Bs {{ number_format($bol->liquido_pagable, 2) }}</p>
                        </div>
                        <i class="fa-solid fa-print text-purple-400"></i>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @can('planillas.ver')
        <div x-data="{ modalOpen: false }" class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
            <!-- Barra superior -->
            <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <form method="GET" action="{{ route('planillas.index') }}" class="flex items-center gap-2">
                    <select name="per_page" onchange="this.form.submit()"
                            class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7">
                        @foreach([10, 25, 50] as $cant)
                            <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                        @endforeach
                    </select>

                    <input type="number" name="anio" value="{{ $anio }}" placeholder="Filtrar Año (2026)"
                           class="w-40 bg-[#151a28] border border-slate-700 rounded-lg text-xs text-white py-2 px-3">
                </form>

                @can('planillas.generar')
                    <button @click="modalOpen = true" type="button"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                        <i class="fa-solid fa-calculator"></i>
                        <span>Generar Planilla Mensual</span>
                    </button>
                @endcan
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                            <th class="py-3.5 px-5">Periodo</th>
                            <th class="py-3.5 px-4 text-center">Personal</th>
                            <th class="py-3.5 px-4 text-right">Total Ganado</th>
                            <th class="py-3.5 px-4 text-right">Desc. Gestora/Otros</th>
                            <th class="py-3.5 px-4 text-right">Líquido Pagable</th>
                            <th class="py-3.5 px-4 text-center">Estado</th>
                            <th class="py-3.5 px-5 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50 text-sm">
                        @forelse($planillas as $plan)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="py-3.5 px-5">
                                    <p class="font-bold text-white">{{ $plan->nombre_mes }} {{ $plan->anio }}</p>
                                    <p class="text-[11px] text-slate-400">SMN Ref: Bs {{ number_format($plan->smn_aplicado, 2) }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-slate-700/70 text-slate-200">{{ $plan->detalles_count }} emp.</span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-xs text-slate-200">
                                    Bs {{ number_format($plan->total_ganado_general, 2, '.', ',') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-xs text-rose-400">
                                    - Bs {{ number_format($plan->total_descuentos_general, 2, '.', ',') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-xs font-bold text-emerald-400">
                                    Bs {{ number_format($plan->total_liquido_general, 2, '.', ',') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $plan->estado === 'Aprobada' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border-amber-500/30' }}">
                                        {{ $plan->estado }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('planillas.show', $plan) }}"
                                           class="px-3 py-1.5 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-600 hover:text-white text-xs font-semibold transition-colors">
                                            <i class="fa-solid fa-table-list mr-1"></i> Ver Detalle
                                        </a>

                                        @if($plan->estado === 'Borrador')
                                            @can('planillas.generar')
                                                <form action="{{ route('planillas.destroy', $plan) }}" method="POST" class="inline form-eliminar">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">Aún no se han generado planillas de sueldos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($planillas->hasPages())
                <div class="p-4 border-t border-slate-700/60">{{ $planillas->links() }}</div>
            @endif

            <!-- Modal Generar Planilla -->
            <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
                <div @click.away="modalOpen = false" class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-md p-6 shadow-2xl">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                        <h3 class="text-base font-bold text-white uppercase">Generar Planilla Mensual</h3>
                        <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <form action="{{ route('planillas.store') }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Mes *</label>
                                <select name="mes" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                                    @foreach([1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'] as $num => $nom)
                                        <option value="{{ $num }}" {{ date('n') == $num ? 'selected' : '' }}>{{ $nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Gestión (Año) *</label>
                                <input type="number" name="anio" value="{{ date('Y') }}" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Salario Mínimo Nacional (Bs) *</label>
                            <input type="number" step="0.01" name="smn_aplicado" value="2500.00" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                            <p class="text-[11px] text-slate-400 mt-1">Base legal para cálculo automático del Bono de Antigüedad (D.S. 21060).</p>
                        </div>

                        <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                            <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                            <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold rounded-lg">Calcular Planilla</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar borrador de planilla?',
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
