<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-sky-400"></i>
            <span>Editar Expediente: {{ $empleado->nombre_completo }}</span>
        </h1>
    </x-slot>

    <div class="max-w-6xl mx-auto bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
        <form action="{{ route('empleados.update', $empleado) }}" method="POST" enctype="multipart/form-data"
              x-data="{ photoPreview: '{{ $empleado->foto_url }}' }">
            @csrf
            @method('PUT')

            <!-- SECCIÓN 1 -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-address-card mr-1.5"></i> 1. Datos Personales e Identificación
            </h3>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
                <div class="flex flex-col items-center justify-center p-4 bg-[#151a28]/60 rounded-xl border border-slate-700/50">
                    <img :src="photoPreview" alt="Vista previa"
                         class="w-28 h-28 rounded-full object-cover border-4 border-sky-500/50 shadow-lg">
                    <label class="mt-3 cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 bg-sky-600/20 hover:bg-sky-600 text-sky-300 hover:text-white border border-sky-500/40 rounded-lg text-xs font-semibold transition-all">
                        <i class="fa-solid fa-camera"></i>
                        <span>Cambiar Foto</span>
                        <input type="file" name="foto" accept="image/*" class="hidden"
                               @change="const file = $event.target.files[0]; if(file){ photoPreview = URL.createObjectURL(file); }">
                    </label>
                </div>

                <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Código Empleado *</label>
                        <input type="text" name="codigo" value="{{ old('codigo', $empleado->codigo) }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombres *</label>
                        <input type="text" name="nombres" value="{{ old('nombres', $empleado->nombres) }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Apellidos *</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos', $empleado->apellidos) }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nro. CI *</label>
                            <input type="text" name="ci" value="{{ old('ci', $empleado->ci) }}" required
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Exp. *</label>
                            <select name="expedido" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                                @foreach(['SC', 'LP', 'CB', 'OR', 'PT', 'TJ', 'CH', 'BN', 'PD'] as $dep)
                                    <option value="{{ $dep }}" {{ old('expedido', $empleado->expedido) == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $empleado->fecha_nacimiento?->format('Y-m-d')) }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Género *</label>
                        <select name="genero" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            @foreach(['Masculino', 'Femenino', 'Otro'] as $gen)
                                <option value="{{ $gen }}" {{ old('genero', $empleado->genero) == $gen ? 'selected' : '' }}>{{ $gen }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono / Celular</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $empleado->telefono) }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Correo Personal</label>
                        <input type="email" name="email_personal" value="{{ old('email_personal', $empleado->email_personal) }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado Civil</label>
                        <select name="estado_civil" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="">-- Seleccione --</option>
                            @foreach(['Soltero(a)', 'Casado(a)', 'Concubinato', 'Divorciado(a)', 'Viudo(a)'] as $ec)
                                <option value="{{ $ec }}" {{ old('estado_civil', $empleado->estado_civil) == $ec ? 'selected' : '' }}>{{ $ec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Dirección Domicilio (Santa Cruz)</label>
                        <input type="text" name="direccion" value="{{ old('direccion', $empleado->direccion) }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2 -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-sky-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-briefcase mr-1.5"></i> 2. Información Contractual y Seguridad Social (Bolivia)
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Sucursal Asignada *</label>
                    <select name="sucursal_id" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        @foreach($sucursales as $suc)
                            <option value="{{ $suc->id }}" {{ old('sucursal_id', $empleado->sucursal_id) == $suc->id ? 'selected' : '' }}>{{ $suc->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Cargo / Puesto *</label>
                    <select name="cargo_id" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        @foreach($cargos as $cargo)
                            <option value="{{ $cargo->id }}" {{ old('cargo_id', $empleado->cargo_id) == $cargo->id ? 'selected' : '' }}>
                                {{ $cargo->nombre }} ({{ $cargo->departamento->nombre }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha de Ingreso *</label>
                    <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', $empleado->fecha_ingreso->format('Y-m-d')) }}" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Tipo de Contrato *</label>
                    <select name="tipo_contrato" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        @foreach(['Indefinido', 'Plazo Fijo', 'Consultor', 'Pasantía'] as $tc)
                            <option value="{{ $tc }}" {{ old('tipo_contrato', $empleado->tipo_contrato) == $tc ? 'selected' : '' }}>{{ $tc }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Haber Básico (Bs) *</label>
                    <input type="number" step="0.01" name="haber_basico" value="{{ old('haber_basico', $empleado->haber_basico) }}" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">NUA / CUA (Gestora Pública)</label>
                    <input type="text" name="nua_cua" value="{{ old('nua_cua', $empleado->nua_cua) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Matrícula CNS</label>
                    <input type="text" name="matricula_cns" value="{{ old('matricula_cns', $empleado->matricula_cns) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado Laboral *</label>
                    <select name="estado" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        @foreach(['Activo', 'Vacaciones', 'Baja Médica', 'Retirado'] as $est)
                            <option value="{{ $est }}" {{ old('estado', $empleado->estado) == $est ? 'selected' : '' }}>{{ $est }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Banco</label>
                    <input type="text" name="banco" value="{{ old('banco', $empleado->banco) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nro. Cuenta Bancaria</label>
                    <input type="text" name="numero_cuenta" value="{{ old('numero_cuenta', $empleado->numero_cuenta) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Vincular Usuario del Sistema</label>
                    <select name="user_id" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        <option value="">-- Sin acceso al sistema --</option>
                        @foreach($usuariosDisponibles as $u)
                            <option value="{{ $u->id }}" {{ old('user_id', $empleado->user_id) == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- SECCIÓN 3 -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-kit-medical mr-1.5"></i> 3. Contacto de Emergencia
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre Familiar / Contacto</label>
                    <input type="text" name="contacto_emergencia_nombre" value="{{ old('contacto_emergencia_nombre', $empleado->contacto_emergencia_nombre) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono Emergencia</label>
                    <input type="text" name="contacto_emergencia_telefono" value="{{ old('contacto_emergencia_telefono', $empleado->contacto_emergencia_telefono) }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                <a href="{{ route('empleados.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-sm font-medium rounded-lg">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2 bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-rotate mr-1.5"></i> Actualizar Expediente
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
