<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-map-location-dot text-sky-400"></i>
            <span>Sucursales y Sedes</span>
        </h1>
    </x-slot>

    <div x-data="{
            modalOpen: false,
            editMode: false,
            actionUrl: '{{ route('sucursales.store') }}',
            form: { nombre: '', ciudad: 'Santa Cruz de la Sierra', direccion: '', telefono: '', estado: '1' },
            openCreate() {
                this.editMode = false;
                this.actionUrl = '{{ route('sucursales.store') }}';
                this.form = { nombre: '', ciudad: 'Santa Cruz de la Sierra', direccion: '', telefono: '', estado: '1' };
                this.modalOpen = true;
            },
            openEdit(item) {
                this.editMode = true;
                this.actionUrl = '/admin/sucursales/' + item.id;
                this.form = {
                    nombre: item.nombre,
                    ciudad: item.ciudad,
                    direccion: item.direccion ?? '',
                    telefono: item.telefono ?? '',
                    estado: item.estado ? '1' : '0'
                };
                this.modalOpen = true;
            }
         }"
         class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">

        <!-- Barra de búsqueda y acciones -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('sucursales.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7 focus:border-indigo-500">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <div class="relative flex-1 sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Buscar sucursal, ciudad o dirección..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200 placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                @if($search)
                    <a href="{{ route('sucursales.index') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-xs" title="Limpiar">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            @can('empresa.gestionar')
                <button @click="openCreate()" type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-indigo-600/25 transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>Nueva Sucursal</span>
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Sucursal</th>
                        <th class="py-3.5 px-4">Ciudad</th>
                        <th class="py-3.5 px-4">Dirección / Teléfono</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($sucursales as $sucursal)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-white">{{ $sucursal->nombre }}</td>
                            <td class="py-3.5 px-4 text-slate-300">{{ $sucursal->ciudad }}</td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs text-slate-300">{{ $sucursal->direccion ?? 'Sin dirección' }}</p>
                                <p class="text-xs text-slate-500">{{ $sucursal->telefono ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $sucursal->estado ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-400 border border-rose-500/30' }}">
                                    {{ $sucursal->estado ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @can('empresa.gestionar')
                                    <div class="inline-flex items-center gap-2">
                                        <button @click="openEdit({{ $sucursal->toJson() }})" type="button"
                                                class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('sucursales.destroy', $sucursal) }}" method="POST" class="inline form-eliminar">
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
                            <td colspan="5" class="py-8 text-center text-slate-400">No se encontraron sucursales.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sucursales->hasPages())
            <div class="p-4 border-t border-slate-700/60">
                {{ $sucursales->links() }}
            </div>
        @endif

        <!-- Modal Crear / Editar -->
        <div x-show="modalOpen" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
            <div @click.away="modalOpen = false"
                 class="bg-[#1e2538] border border-slate-700 rounded-xl w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-slate-700/60">
                    <h3 class="text-base font-bold text-white uppercase" x-text="editMode ? 'Editar Sucursal' : 'Nueva Sucursal'"></h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form :action="actionUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre de Sucursal *</label>
                        <input type="text" name="nombre" x-model="form.nombre" required placeholder="Ej: Oficina Central Equipetrol"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Ciudad *</label>
                            <input type="text" name="ciudad" x-model="form.ciudad" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono</label>
                            <input type="text" name="telefono" x-model="form.telefono" placeholder="Ej: 3-3456789"
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Dirección</label>
                        <input type="text" name="direccion" x-model="form.direccion" placeholder="Ej: Av. San Martín, Calle 5 Oeste"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado</label>
                        <select name="estado" x-model="form.estado" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="1">Activa</option>
                            <option value="0">Inactiva</option>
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
                    title: '¿Eliminar sucursal?',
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
