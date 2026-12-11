<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-users-gear text-indigo-400"></i>
            <span>Gestión de Usuarios</span>
        </h1>
    </x-slot>

    <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl shadow-xl overflow-hidden">
        <!-- Barra superior: Buscador + Botón Nuevo -->
        <div class="p-5 border-b border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('users.index') }}" class="flex items-center gap-2 w-full sm:w-80">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Buscar por nombre, correo o CI..."
                           class="w-full pl-9 pr-3 py-2 text-sm bg-[#151a28] border border-slate-700 rounded-lg text-slate-200 placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                @if($search)
                    <a href="{{ route('users.index') }}" class="px-3 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-xs" title="Limpiar">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            @can('usuarios.crear')
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-indigo-600/25 transition-all">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Nuevo Usuario</span>
                </a>
            @endcan
        </div>

        <!-- Tabla Responsiva -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#151a28]/80 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-700/60">
                        <th class="py-3.5 px-5">Usuario</th>
                        <th class="py-3.5 px-4">CI / Teléfono</th>
                        <th class="py-3.5 px-4">Rol Asignado</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                         class="w-10 h-10 rounded-full object-cover border border-indigo-500/50 shrink-0">
                                    <div>
                                        <p class="font-semibold text-white">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-300">
                                <p class="text-xs font-medium">{{ $user->ci ?? 'Sin CI' }}</p>
                                <p class="text-xs text-slate-500">{{ $user->telefono ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                @foreach($user->roles as $role)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $role->name === 'SUPER ADMIN' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' }}">
                                        <i class="fa-solid fa-shield-halved text-[10px]"></i>
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($user->estado)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                        Activo
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-500/15 text-rose-400 border border-rose-500/30">
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @can('usuarios.editar')
                                        <a href="{{ route('users.edit', $user) }}"
                                           class="p-2 rounded-lg bg-sky-500/15 text-sky-400 hover:bg-sky-500 hover:text-white transition-colors"
                                           title="Editar Usuario">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan

                                    @can('usuarios.eliminar')
                                        @if($user->id !== Auth::id())
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline form-eliminar">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-2 rounded-lg bg-rose-500/15 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors"
                                                        title="Eliminar Usuario">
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
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                No se encontraron usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($users->hasPages())
            <div class="p-4 border-t border-slate-700/60">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar este usuario?',
                    text: 'Esta acción eliminará su cuenta y foto de forma permanente.',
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
