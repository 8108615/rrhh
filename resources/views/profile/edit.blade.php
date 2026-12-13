<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-circle text-indigo-400"></i>
            <span>Mi Perfil de Usuario</span>
        </h1>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Tarjeta 1: Información Personal y Foto -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-300 border-b border-slate-700/60 pb-2 mb-5">
                <i class="fa-solid fa-id-badge mr-1.5"></i> Datos de Cuenta y Fotografía
            </h3>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                  x-data="{ photoPreview: '{{ $user->avatar_url }}' }">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Columna Foto -->
                    <div class="flex flex-col items-center justify-center p-5 bg-[#151a28]/70 rounded-xl border border-slate-700/50">
                        <img :src="photoPreview" alt="{{ $user->name }}"
                             class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500 shadow-lg">

                        <label class="mt-4 cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/40 rounded-lg text-xs font-semibold transition-all">
                            <i class="fa-solid fa-camera"></i>
                            <span>Cambiar Fotografía</span>
                            <input type="file" name="avatar" accept="image/*" class="hidden"
                                   @change="const file = $event.target.files[0]; if(file){ photoPreview = URL.createObjectURL(file); }">
                        </label>
                        <span class="mt-2 px-2.5 py-0.5 text-[11px] font-bold uppercase rounded-full bg-indigo-500/20 text-indigo-300">
                            {{ $user->getRoleNames()->first() }}
                        </span>
                    </div>

                    <!-- Columna Formulario -->
                    <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre Completo *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Correo Electrónico *</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Cédula de Identidad (CI)</label>
                            <input type="text" name="ci" value="{{ old('ci', $user->ci) }}"
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono / Celular</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $user->telefono) }}"
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>

                        <div class="sm:col-span-2 pt-3 flex justify-end">
                            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Guardar Cambios del Perfil
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tarjeta 2: Seguridad y Cambio de Contraseña -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
            <h3 class="text-sm font-bold uppercase tracking-wider text-sky-400 border-b border-slate-700/60 pb-2 mb-5">
                <i class="fa-solid fa-key mr-1.5"></i> Actualizar Contraseña
            </h3>

            <form action="{{ route('profile.password') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Contraseña Actual *</label>
                    <input type="password" name="current_password" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nueva Contraseña *</label>
                    <input type="password" name="password" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Confirmar Nueva *</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div class="sm:col-span-3 pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                        <i class="fa-solid fa-shield-halved mr-1.5"></i> Actualizar Contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
