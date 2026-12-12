<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-emerald-400"></i>
            <span>Registrar Nuevo Empleado</span>
        </h1>
    </x-slot>

    <div class="max-w-6xl mx-auto bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl">
        <form action="{{ route('empleados.store') }}" method="POST" enctype="multipart/form-data"
              x-data="{
                  photoPreview: 'https://ui-avatars.com/api/?name=Nuevo+Empleado&background=10b981&color=fff&bold=true',
                  salariosCargos: {{ $cargos->pluck('salario_base_referencial', 'id')->toJson() }},
                  haberBasico: '{{ old('haber_basico', '2500.00') }}',
                  actualizarSalario(cargoId) {
                      if (this.salariosCargos[cargoId]) {
                          this.haberBasico = this.salariosCargos[cargoId];
                      }
                  }
              }">
            @csrf

            <!-- SECCIÓN 1: DATOS PERSONALES Y FOTO -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-address-card mr-1.5"></i> 1. Datos Personales e Identificación
            </h3>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
                <!-- Foto -->
                <div class="flex flex-col items-center justify-center p-4 bg-[#151a28]/60 rounded-xl border border-slate-700/50">
                    <img :src="photoPreview" alt="Vista previa"
                         class="w-28 h-28 rounded-full object-cover border-4 border-emerald-500/50 shadow-lg">
                    <label class="mt-3 cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/40 rounded-lg text-xs font-semibold transition-all">
                        <i class="fa-solid fa-camera"></i>
                        <span>Subir Foto</span>
                        <input type="file" name="foto" accept="image/*" class="hidden"
                               @change="const file = $event.target.files[0]; if(file){ photoPreview = URL.createObjectURL(file); }">
                    </label>
                    <p class="text-[11px] text-slate-400 mt-2">Máx. 2MB (JPG/PNG)</p>
                </div>

                <!-- Campos Personales -->
                <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Código Empleado *</label>
                        <input type="text" name="codigo" value="{{ old('codigo', $siguienteCodigo) }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombres *</label>
                        <input type="text" name="nombres" value="{{ old('nombres') }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Apellidos *</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos') }}" required
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nro. CI *</label>
                            <input type="text" name="ci" value="{{ old('ci') }}" required placeholder="8108615"
                                   class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Exp. *</label>
                            <select name="expedido" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                                @foreach(['SC', 'LP', 'CB', 'OR', 'PT', 'TJ', 'CH', 'BN', 'PD'] as $dep)
                                    <option value="{{ $dep }}" {{ old('expedido', 'SC') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Género *</label>
                        <select name="genero" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono / Celular</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" placeholder="77012345"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Correo Personal</label>
                        <input type="email" name="email_personal" value="{{ old('email_personal') }}"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado Civil</label>
                        <select name="estado_civil" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                            <option value="">-- Seleccione --</option>
                            @foreach(['Soltero(a)', 'Casado(a)', 'Concubinato', 'Divorciado(a)', 'Viudo(a)'] as $ec)
                                <option value="{{ $ec }}" {{ old('estado_civil') == $ec ? 'selected' : '' }}>{{ $ec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Dirección Domicilio (Santa Cruz)</label>
                        <input type="text" name="direccion" value="{{ old('direccion') }}" placeholder="Ej: Av. Beni 3er Anillo Interno #45"
                               class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: DATOS CONTRACTUALES Y SEGURIDAD SOCIAL (BOLIVIA) -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-sky-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-briefcase mr-1.5"></i> 2. Información Contractual y Seguridad Social (Bolivia)
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Sucursal Asignada *</label>
                    <select name="sucursal_id" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        <option value="">-- Seleccione Sucursal --</option>
                        @foreach($sucursales as $suc)
                            <option value="{{ $suc->id }}" {{ old('sucursal_id') == $suc->id ? 'selected' : '' }}>{{ $suc->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Cargo / Puesto *</label>
                    <select name="cargo_id" required @change="actualizarSalario($event.target.value)"
                            class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        <option value="">-- Seleccione Cargo --</option>
                        @foreach($cargos as $cargo)
                            <option value="{{ $cargo->id }}" {{ old('cargo_id') == $cargo->id ? 'selected' : '' }}>
                                {{ $cargo->nombre }} ({{ $cargo->departamento->nombre }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Fecha de Ingreso *</label>
                    <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', date('Y-m-d')) }}" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Tipo de Contrato *</label>
                    <select name="tipo_contrato" required class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        @foreach(['Indefinido', 'Plazo Fijo', 'Consultor', 'Pasantía'] as $tc)
                            <option value="{{ $tc }}" {{ old('tipo_contrato') == $tc ? 'selected' : '' }}>{{ $tc }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Haber Básico (Bs) *</label>
                    <input type="number" step="0.01" name="haber_basico" x-model="haberBasico" required
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm font-mono text-emerald-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">NUA / CUA (Gestora Pública)</label>
                    <input type="text" name="nua_cua" value="{{ old('nua_cua') }}" placeholder="Ej: 102938475"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Matrícula CNS (Caja Salud)</label>
                    <input type="text" name="matricula_cns" value="{{ old('matricula_cns') }}" placeholder="Ej: 88-0512-MGE"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Estado Laboral *</label>
                    <select name="estado" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        <option value="Activo" selected>Activo</option>
                        <option value="Vacaciones">Vacaciones</option>
                        <option value="Baja Médica">Baja Médica</option>
                        <option value="Retirado">Retirado</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Banco (Abono Sueldo)</label>
                    <input type="text" name="banco" value="{{ old('banco') }}" placeholder="Ej: Banco Mercantil Santa Cruz"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nro. Cuenta Bancaria</label>
                    <input type="text" name="numero_cuenta" value="{{ old('numero_cuenta') }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Vincular Usuario del Sistema (Opcional)</label>
                    <select name="user_id" class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                        <option value="">-- Sin acceso al sistema --</option>
                        @foreach($usuariosDisponibles as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- SECCIÓN 3: CONTACTO DE EMERGENCIA -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-4 border-b border-slate-700/60 pb-2">
                <i class="fa-solid fa-kit-medical mr-1.5"></i> 3. Contacto de Emergencia
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Nombre Familiar / Contacto</label>
                    <input type="text" name="contacto_emergencia_nombre" value="{{ old('contacto_emergencia_nombre') }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Teléfono Emergencia</label>
                    <input type="text" name="contacto_emergencia_telefono" value="{{ old('contacto_emergencia_telefono') }}"
                           class="w-full bg-[#151a28] border border-slate-700 rounded-lg text-sm text-white">
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-700/60 flex justify-end gap-3">
                <a href="{{ route('empleados.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-sm font-medium rounded-lg">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-lg shadow-lg">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Guardar Expediente
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
