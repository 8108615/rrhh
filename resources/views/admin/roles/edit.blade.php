<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-sliders text-sky-400"></i>
            <span>Editar Rol: {{ $role->name }}</span>
        </h1>
    </x-slot>

    <div class="max-w-5xl mx-auto bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre del Rol *</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" required
                       {{ $role->name === 'SUPER ADMIN' ? 'readonly' : '' }}
                       class="w-full md:w-1/2 bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white uppercase focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-300 mb-4 border-b border-slate-700/60 pb-2">
                Permisos Asignados
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($permisosAgrupados as $modulo => $permisos)
                    <div class="bg-[#151a28]/80 border border-slate-700/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-sky-400 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Módulo: {{ $modulo }}</span>
                        </h4>
                        <div class="space-y-2">
                            @foreach($permisos as $permiso)
                                <label class="flex items-center gap-2.5 text-xs text-slate-300 cursor-pointer hover:text-white">
                                    <input type="checkbox" name="permissions[]" value="{{ $permiso->name }}"
                                           {{ in_array($permiso->name, $rolePermissions) ? 'checked' : '' }}
                                           class="rounded bg-[#1e2538] border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                    <span>{{ $permiso->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-sm font-medium rounded-lg">
                    Cancelar
                </a>
                <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-rotate mr-1.5"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
