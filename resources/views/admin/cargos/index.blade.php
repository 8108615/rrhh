<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-briefcase text-sky-400"></i>
            <span>Catálogo de Cargos</span>
        </h1>
    </x-slot>

    <div x-data="{
            modalOpen: false,
            editMode: false,
            actionUrl: '{{ route('cargos.store') }}',
            form: { departamento_id: '', nombre: '', salario_base_referencial: '2500.00', descripcion: '', estado: '1' },
            openCreate() {
                this.editMode = false;
                this.actionUrl = '{{ route('cargos.store') }}';
                this.form = { departamento_id: '', nombre: '', salario_base_referencial: '2500.00', descripcion: '', estado: '1' };
                this.modalOpen = true;
            },
            openEdit(item) {
                this.editMode = true;
                this.actionUrl = '/admin/cargos/' + item.id;
                this.form = {
                    departamento_id: item.departamento_id,
                    nombre: item.nombre,
                    salario_base_referencial: item.salario_base_referencial,
                    descripcion: item.descripcion ?? '',
                    estado: item.estado ? '1' : '0'
                };
                this.modalOpen = true;
            }
         }"
         class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">

        <!-- Barra de búsqueda y acciones -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('cargos.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7 focus:border-indigo-500">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <div class="relative flex-1 sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Buscar cargo o departamento..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200 placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                @if($search)
                    <a href="{{ route('cargos.index') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-xs" title="Limpiar">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            @can('empresa.gestionar')
                <button @click="openCreate()" type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    <span>Nuevo Cargo</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Cargo</th>
                        <th class="py-3.5 px-4">Departamento</th>
                        <th class="py-3.5 px-4 text-right">Haber Básico Ref. (Bs)</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($cargos as $cargo)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-white">{{ $cargo->nombre }}</p>
                                <p class="text-xs text-slate-400">{{ $cargo->descripcion ?? '' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs bg-sky-500/15 text-sky-300 border border-sky-500/30">
                                    {{ $cargo->departamento->nombre }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-semibold text-emerald-400">
                                Bs {{ number_format($cargo->salario_base_referencial, 2, '.', ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $cargo->estado ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-400 border border-rose-500/30' }}">
                                    {{ $cargo->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @can('empresa.gestionar')
                                    <div class="inline-flex items-center gap-2">
                                        <button @click="openEdit({{ $cargo->toJson() }})" type="button"
                                                class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('cargos.destroy', $cargo) }}" method="POST" class="inline form-eliminar">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No se encontraron cargos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cargos->hasPages())
            <div class="p-4 border-t border-slate-700/60">
                {{ $cargos->links() }}
            </div>
        @endif

        <!-- Modal -->
        <div x-show="modalOpen" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false"
                 class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase" x-text="editMode ? 'Editar Cargo' : 'Nuevo Cargo'"></h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form :action="actionUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Departamento *</label>
                        <select name="departamento_id" x-model="form.departamento_id" required
                                class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="">-- Seleccione Departamento --</option>
                            @foreach($departamentos as $depto)
                                <option value="{{ $depto->id }}">{{ $depto->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre del Cargo *</label>
                            <input type="text" name="nombre" x-model="form.nombre" required placeholder="Ej: Analista de RRHH"
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Haber Básico Ref. (Bs) *</label>
                            <input type="number" step="0.01" name="salario_base_referencial" x-model="form.salario_base_referencial" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Descripción / Funciones</label>
                        <textarea name="descripcion" x-model="form.descripcion" rows="2"
                                  class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado</label>
                        <select name="estado" x-model="form.estado" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                        <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-700 text-slate-200 text-sm rounded-lg">Cancelar</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg">Guardar</button>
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
                    title: '¿Eliminar cargo?',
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
