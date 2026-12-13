<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold tracking-wide text-white uppercase flex items-center gap-2">
            <i class="fa-solid fa-file-contract text-indigo-400"></i>
            <span>Ficha de Personal · {{ $empleado->codigo }}</span>
        </h1>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Cabecera Perfil -->
        <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
                <img src="{{ $empleado->foto_url }}" alt="{{ $empleado->nombre_completo }}"
                     class="w-24 h-24 rounded-full object-cover border-4 border-emerald-500/50 shadow-lg">
                <div>
                    <span class="px-2.5 py-0.5 text-xs font-mono font-bold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        {{ $empleado->codigo }}
                    </span>
                    <h2 class="text-2xl font-bold text-white mt-1">{{ $empleado->nombre_completo }}</h2>
                    <p class="text-sm text-sky-400 font-medium">{{ $empleado->cargo->nombre }} · {{ $empleado->cargo->departamento->nombre }}</p>
                    <p class="text-xs text-slate-400 mt-1"><i class="fa-solid fa-location-dot mr-1 text-emerald-400"></i> {{ $empleado->sucursal->nombre }} ({{ $empleado->sucursal->ciudad }})</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('empleados.contrato', $empleado) }}" target="_blank"
                   class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold rounded-lg shadow">
                    <i class="fa-solid fa-file-signature mr-1"></i> Contrato PDF
                </a>

                <a href="{{ route('empleados.certificado', $empleado) }}" target="_blank"
                   class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold rounded-lg shadow">
                    <i class="fa-solid fa-award mr-1"></i> Certificado Trabajo
                </a>

                <a href="{{ route('empleados.index') }}" class="px-3.5 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-semibold rounded-lg">
                    Volver
                </a>

                @can('empleados.editar')
                    <a href="{{ route('empleados.edit', $empleado) }}" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-semibold rounded-lg">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Editar
                    </a>
                @endcan
            </div>
        </div>

        <!-- Detalles en 2 columnas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl space-y-3 text-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-400 border-b border-slate-700/60 pb-2">Datos Personales</h3>
                <p><span class="text-slate-400">Cédula de Identidad:</span> <strong class="text-white">{{ $empleado->ci }} {{ $empleado->expedido }}</strong></p>
                <p><span class="text-slate-400">Fecha Nacimiento:</span> <strong class="text-white">{{ $empleado->fecha_nacimiento?->format('d/m/Y') ?? 'No registrada' }}</strong></p>
                <p><span class="text-slate-400">Género / Estado Civil:</span> <strong class="text-white">{{ $empleado->genero }} · {{ $empleado->estado_civil ?? '-' }}</strong></p>
                <p><span class="text-slate-400">Teléfono:</span> <strong class="text-white">{{ $empleado->telefono ?? '-' }}</strong></p>
                <p><span class="text-slate-400">Correo Personal:</span> <strong class="text-white">{{ $empleado->email_personal ?? '-' }}</strong></p>
                <p><span class="text-slate-400">Dirección:</span> <strong class="text-white">{{ $empleado->direccion ?? '-' }}</strong></p>
                <p><span class="text-slate-400">Emergencia:</span> <strong class="text-amber-300">{{ $empleado->contacto_emergencia_nombre ?? '-' }} ({{ $empleado->contacto_emergencia_telefono ?? '-' }})</strong></p>
            </div>

            <div class="bg-[#1e2538] border border-slate-700/60 rounded-xl p-6 shadow-xl space-y-3 text-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-sky-400 border-b border-slate-700/60 pb-2">Datos Contractuales y Bolivia</h3>
                <p><span class="text-slate-400">Fecha de Ingreso:</span> <strong class="text-white">{{ $empleado->fecha_ingreso->format('d/m/Y') }}</strong></p>
                <p><span class="text-slate-400">Tipo de Contrato:</span> <strong class="text-white">{{ $empleado->tipo_contrato }}</strong></p>
                <p><span class="text-slate-400">Haber Básico:</span> <strong class="text-emerald-400 font-mono">Bs {{ number_format($empleado->haber_basico, 2, '.', ',') }}</strong></p>
                <p><span class="text-slate-400">NUA / CUA (Gestora):</span> <strong class="text-white">{{ $empleado->nua_cua ?? 'Pendiente' }}</strong></p>
                <p><span class="text-slate-400">Matrícula CNS:</span> <strong class="text-white">{{ $empleado->matricula_cns ?? 'Pendiente' }}</strong></p>
                <p><span class="text-slate-400">Cuenta Bancaria:</span> <strong class="text-white">{{ $empleado->banco ?? '-' }} · {{ $empleado->numero_cuenta ?? '-' }}</strong></p>
                <p><span class="text-slate-400">Usuario del Sistema:</span>
                    @if($empleado->user)
                        <span class="px-2 py-0.5 text-xs rounded bg-indigo-500/20 text-indigo-300">{{ $empleado->user->email }}</span>
                    @else
                        <span class="text-slate-500">Sin cuenta vinculada</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
