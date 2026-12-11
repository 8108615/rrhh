<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-indigo-400"></i>
            <span>Registrar Nuevo Usuario</span>
        </h1>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data"
              x-data="{ photoPreview: 'https://ui-avatars.com/api/?name=Nuevo+Usuario&background=0D8ABC&color=fff&bold=true' }">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Columna Foto -->
                <div class="flex flex-col items-center justify-center p-4 bg-[#151a28]/60 rounded-xl border border-slate-700/50">
                    <img :src="photoPreview" alt="Vista previa"
                         class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500/60 shadow-lg">

                    <label class="mt-4 cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/40 rounded-lg text-xs font-semibold transition-all">
                        <i class="fa-solid fa-camera"></i>
                        <span>Seleccionar Foto</span>
                        <input type="file" name="avatar" accept="image/*" class="hidden"
                               @change="const file = $event.target.files[0]; if(file){ photoPreview = URL.createObjectURL(file); }">
                    </label>
                    <p class="text-[11px] text-slate-400 mt-2 text-center">JPG, PNG o WEBP (Máx. 2MB)</p>
                </div>

                <!-- Columna Datos -->
                <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre Completo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Correo Electrónico *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Cédula de Identidad (CI)</label>
                        <input type="text" name="ci" value="{{ old('ci') }}" placeholder="Ej: 8108615 SC"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono / Celular</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 77012345"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Rol del Sistema *</label>
                        <select name="role" required
                                class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Seleccione un Rol --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Contraseña *</label>
                        <input type="password" name="password" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Confirmar Contraseña *</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado de Cuenta</label>
                        <select name="estado"
                                class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="1" selected>Activo (Acceso permitido)</option>
                            <option value="0">Inactivo (Acceso bloqueado)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-sm font-medium rounded-lg transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg shadow-indigo-600/30 transition-colors">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
