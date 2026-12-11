<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-lock text-indigo-400"></i>
            <span>Roles y Matriz de Permisos</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <div class="p-5 border-b border-slate-700/60 flex items-center justify-between">
            <p class="text-sm text-slate-400">Administra los niveles de acceso y permisos por módulo.</p>

            @can('roles.crear')
                <a href="{{ route('roles.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-indigo-600/25 transition-all">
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
                    @foreach($roles as $role)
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
                    @endforeach
                </tbody>
            </table>
        </div>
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
