<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sucursalId = $request->input('sucursal_id');
        $estado = $request->input('estado');
        $perPage = $request->input('per_page', 10);

        $empleados = Empleado::with(['sucursal', 'cargo.departamento', 'user'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%")
                      ->orWhere('ci', 'like', "%{$search}%")
                      ->orWhere('codigo', 'like', "%{$search}%");
                });
            })
            ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId))
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $sucursales = Sucursal::where('estado', true)->orderBy('nombre')->get();

        return view('admin.empleados.index', compact('empleados', 'sucursales', 'search', 'sucursalId', 'estado', 'perPage'));
    }

    public function create()
    {
        $sucursales = Sucursal::where('estado', true)->orderBy('nombre')->get();
        $cargos = Cargo::with('departamento')->where('estado', true)->orderBy('nombre')->get();
        $usuariosDisponibles = User::whereDoesntHave('empleado')->where('estado', true)->orderBy('name')->get();

        // Generar siguiente código correlativo EMP-0001
        $ultimoId = Empleado::max('id') ?? 0;
        $siguienteCodigo = 'EMP-' . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

        return view('admin.empleados.create', compact('sucursales', 'cargos', 'usuariosDisponibles', 'siguienteCodigo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo'                       => ['required', 'string', 'max:20', 'unique:empleados,codigo'],
            'user_id'                      => ['nullable', 'exists:users,id', 'unique:empleados,user_id'],
            'sucursal_id'                  => ['required', 'exists:sucursals,id'],
            'cargo_id'                     => ['required', 'exists:cargos,id'],
            'nombres'                      => ['required', 'string', 'max:150'],
            'apellidos'                    => ['required', 'string', 'max:150'],
            'ci'                           => ['required', 'string', 'max:20', 'unique:empleados,ci'],
            'expedido'                     => ['required', 'string', 'max:5'],
            'fecha_nacimiento'             => ['nullable', 'date'],
            'genero'                       => ['required', 'in:Masculino,Femenino,Otro'],
            'estado_civil'                 => ['nullable', 'string', 'max:30'],
            'telefono'                     => ['nullable', 'string', 'max:25'],
            'email_personal'               => ['nullable', 'email', 'max:255'],
            'direccion'                    => ['nullable', 'string', 'max:255'],
            'foto'                         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'contacto_emergencia_nombre'   => ['nullable', 'string', 'max:150'],
            'contacto_emergencia_telefono' => ['nullable', 'string', 'max:25'],
            'fecha_ingreso'                => ['required', 'date'],
            'tipo_contrato'                => ['required', 'in:Indefinido,Plazo Fijo,Consultor,Pasantía'],
            'haber_basico'                 => ['required', 'numeric', 'min:0'],
            'nua_cua'                      => ['nullable', 'string', 'max:30'],
            'matricula_cns'                => ['nullable', 'string', 'max:30'],
            'banco'                        => ['nullable', 'string', 'max:100'],
            'numero_cuenta'                => ['nullable', 'string', 'max:40'],
            'estado'                       => ['required', 'in:Activo,Vacaciones,Baja Médica,Retirado'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('empleados', 'public');
        }

        Empleado::create($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Expediente del empleado registrado correctamente.');
    }

    public function show(Empleado $empleado)
    {
        $empleado->load(['sucursal', 'cargo.departamento', 'user']);
        return view('admin.empleados.show', compact('empleado'));
    }

    public function edit(Empleado $empleado)
    {
        $sucursales = Sucursal::where('estado', true)->orderBy('nombre')->get();
        $cargos = Cargo::with('departamento')->where('estado', true)->orderBy('nombre')->get();
        $usuariosDisponibles = User::where(function ($q) use ($empleado) {
            $q->whereDoesntHave('empleado')
              ->orWhere('id', $empleado->user_id);
        })->where('estado', true)->orderBy('name')->get();

        return view('admin.empleados.edit', compact('empleado', 'sucursales', 'cargos', 'usuariosDisponibles'));
    }

    public function update(Request $request, Empleado $empleado)
    {
        $validated = $request->validate([
            'codigo'                       => ['required', 'string', 'max:20', Rule::unique('empleados')->ignore($empleado->id)],
            'user_id'                      => ['nullable', 'exists:users,id', Rule::unique('empleados')->ignore($empleado->id)],
            'sucursal_id'                  => ['required', 'exists:sucursals,id'],
            'cargo_id'                     => ['required', 'exists:cargos,id'],
            'nombres'                      => ['required', 'string', 'max:150'],
            'apellidos'                    => ['required', 'string', 'max:150'],
            'ci'                           => ['required', 'string', 'max:20', Rule::unique('empleados')->ignore($empleado->id)],
            'expedido'                     => ['required', 'string', 'max:5'],
            'fecha_nacimiento'             => ['nullable', 'date'],
            'genero'                       => ['required', 'in:Masculino,Femenino,Otro'],
            'estado_civil'                 => ['nullable', 'string', 'max:30'],
            'telefono'                     => ['nullable', 'string', 'max:25'],
            'email_personal'               => ['nullable', 'email', 'max:255'],
            'direccion'                    => ['nullable', 'string', 'max:255'],
            'foto'                         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'contacto_emergencia_nombre'   => ['nullable', 'string', 'max:150'],
            'contacto_emergencia_telefono' => ['nullable', 'string', 'max:25'],
            'fecha_ingreso'                => ['required', 'date'],
            'tipo_contrato'                => ['required', 'in:Indefinido,Plazo Fijo,Consultor,Pasantía'],
            'haber_basico'                 => ['required', 'numeric', 'min:0'],
            'nua_cua'                      => ['nullable', 'string', 'max:30'],
            'matricula_cns'                => ['nullable', 'string', 'max:30'],
            'banco'                        => ['nullable', 'string', 'max:100'],
            'numero_cuenta'                => ['nullable', 'string', 'max:40'],
            'estado'                       => ['required', 'in:Activo,Vacaciones,Baja Médica,Retirado'],
        ]);

        if ($request->hasFile('foto')) {
            if ($empleado->foto && Storage::disk('public')->exists($empleado->foto)) {
                Storage::disk('public')->delete($empleado->foto);
            }
            $validated['foto'] = $request->file('foto')->store('empleados', 'public');
        }

        $empleado->update($validated);

        return redirect()->route('empleados.index')
            ->with('success', 'Expediente del empleado actualizado correctamente.');
    }

    public function destroy(Empleado $empleado)
    {
        if ($empleado->foto && Storage::disk('public')->exists($empleado->foto)) {
            Storage::disk('public')->delete($empleado->foto);
        }

        $empleado->delete();

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }

    /**
     * Genera Contrato Individual de Trabajo imprimible con membrete THE GAME S.R.L.
     */
    public function contrato(Empleado $empleado)
    {
        $empleado->load(['sucursal', 'cargo.departamento']);
        return view('admin.empleados.contrato', compact('empleado'));
    }

    /**
     * Genera Certificado de Trabajo oficial imprimible con membrete THE GAME S.R.L.
     */
    public function certificado(Empleado $empleado)
    {
        $empleado->load(['sucursal', 'cargo.departamento']);
        return view('admin.empleados.certificado', compact('empleado'));
    }
}
