<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-gift text-purple-400"></i>
            <span>Aguinaldo de Navidad (Ley Bolivia)</span>
        </h1>
    </x-slot>

    <div x-data="{ modalOpen: false }" class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <div class="p-5 border-b border-slate-700/60 flex items-center justify-between">
            <p class="text-sm text-slate-400">Cálculo anual exento de descuentos (promedio últimos 3 meses).</p>

            @can('planillas.generar')
                <button @click="modalOpen = true" type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    <span>Generar Aguinaldo Gestión</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Gestión</th>
                        <th class="py-3.5 px-4 text-center">Beneficiarios</th>
                        <th class="py-3.5 px-4 text-right">Total Líquido Aguinaldo</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($aguinaldos as $ag)
                        <tr class="hover:bg-slate-800/40">
                            <td class="py-3.5 px-5 font-bold text-white">Gestión {{ $ag->anio }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs bg-slate-700/70 text-slate-200">{{ $ag->detalles_count }} empleados</span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400">
                                Bs {{ number_format($ag->total_aguinaldo_general, 2, '.', ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $ag->estado === 'Aprobado' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border-amber-500/30' }}">
                                    {{ $ag->estado }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('aguinaldos.show', $ag) }}"
                                       class="px-3 py-1.5 rounded-lg bg-indigo-500/20 text-indigo-300 hover:bg-indigo-600 hover:text-white text-xs font-semibold">
                                        Ver Detalle
                                    </a>
                                    @if($ag->estado === 'Borrador')
                                        <form action="{{ route('aguinaldos.destroy', $ag) }}" method="POST" class="inline form-eliminar">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No hay planillas de aguinaldo generadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <div x-show="modalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false" class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-md p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase">Generar Aguinaldo de Navidad</h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form action="{{ route('aguinaldos.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Gestión (Año) *</label>
                        <input type="number" name="anio" value="{{ date('Y') }}" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>
                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold rounded-lg">Calcular Aguinaldo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar').forEach(f => {
            f.addEventListener('submit', e => {
                e.preventDefault();
                Swal.fire({ title: '¿Eliminar borrador?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí', cancelButtonText: 'No' })
                    .then(r => { if (r.isConfirmed) f.submit(); });
            });
        });
    </script>
    @endpush
</x-app-layout>
