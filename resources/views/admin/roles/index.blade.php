<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-lock text-indigo-400"></i>
            <span>Roles y Matriz de Permisos</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <!-- Barra de búsqueda y acciones -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('roles.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select name="per_page" onchange="this.form.submit()"
                        class="bg-[#151a28] border border-slate-700 rounded-lg text-xs text-slate-300 py-2 pl-3 pr-7 focus:border-indigo-500">
                    @foreach([10, 25, 50] as $cant)
                        <option value="{{ $cant }}" {{ $perPage == $cant ? 'selected' : '' }}>{{ $cant }} filas</option>
                    @endforeach
                </select>

                <div class="relative flex-1 sm:w-72">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Buscar rol..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200 placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                @if($search)
                    <a href="{{ route('roles.index') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-xs" title="Limpiar">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            @can('roles.crear')
                <a href="{{ route('roles.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-indigo-600/25 transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>Nuevo Rol</span>
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Rol</th>
                        <th class="py-3.5 px-4 text-center">Usuarios Asignados</th>
                        <th class="py-3.5 px-4 text-center">Permisos Activos</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($roles as $role)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-white">
                                <span class="inline-flex items-center gap-2">
                                    <i class="fa-solid fa-shield-halved {{ $role->name === 'SUPER ADMIN' ? 'text-purple-400' : 'text-indigo-400' }}"></i>
                                    {{ $role->name }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-700/70 text-slate-200">
                                    {{ $role->users_count }} usuarios
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                    {{ $role->permissions_count }} permisos
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @can('roles.editar')
                                        <a href="{{ route('roles.edit', $role) }}"
                                           class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors"
                                           title="Configurar Permisos">
                                            <i class="fa-solid fa-sliders"></i>
                                        </a>
                                    @endcan

                                    @can('roles.eliminar')
                                        @if($role->name !== 'SUPER ADMIN')
                                            <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline form-eliminar-rol">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors"
                                                        title="Eliminar Rol">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No se encontraron roles.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($roles->hasPages())
            <div class="p-4 border-t border-slate-700/60">
                {{ $roles->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar-rol').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar este rol?',
                    text: 'Solo se puede eliminar si ningún usuario lo tiene asignado.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
