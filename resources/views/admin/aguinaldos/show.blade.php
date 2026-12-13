<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-gift text-purple-400"></i>
            <span>Planilla Aguinaldo de Navidad · Gestión {{ $aguinaldo->anio }}</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <div class="p-5 border-b border-slate-700/60 flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('aguinaldos.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-semibold rounded-lg">
                    Volver
                </a>

                <a href="{{ route('aguinaldos.exportar', $aguinaldo) }}"
                   class="px-4 py-2 bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold rounded-lg shadow transition-colors">
                    <i class="fa-solid fa-file-excel mr-1.5"></i> Exportar Excel / Banco
                </a>
            </div>

            @if($aguinaldo->estado === 'Borrador')
                @can('planillas.aprobar')
                    <form action="{{ route('aguinaldos.aprobar', $aguinaldo) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-lg">
                            <i class="fa-solid fa-check-double mr-1"></i> Aprobar Aguinaldo
                        </button>
                    </form>
                @endcan
            @else
                <span class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 text-xs font-bold">Aprobado</span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 uppercase border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Empleado</th>
                        <th class="py-3.5 px-4 text-right">Promedio Indemnizable</th>
                        <th class="py-3.5 px-4 text-center">Tiempo Gestión</th>
                        <th class="py-3.5 px-4 text-right">Líquido Pagable (100%)</th>
                        <th class="py-3.5 px-5 text-right">Papeleta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($detalles as $det)
                        <tr class="hover:bg-slate-800/40">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-white">{{ $det->empleado->nombre_completo }}</p>
                                <p class="text-slate-400">{{ $det->empleado->ci }} {{ $det->empleado->expedido }} · {{ $det->empleado->cargo->nombre }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono text-slate-200">Bs {{ number_format($det->promedio_3_meses, 2) }}</td>
                            <td class="py-3.5 px-4 text-center text-sky-300">{{ $det->meses_trabajados }} meses, {{ $det->dias_trabajados }} días</td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400">Bs {{ number_format($det->liquido_aguinaldo, 2) }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <a href="{{ route('aguinaldos.boleta', $det) }}" target="_blank"
                                   class="p-2 rounded-lg bg-purple-500/15 text-purple-400 hover:bg-purple-600 hover:text-white">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
