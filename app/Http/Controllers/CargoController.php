<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Departamento;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $cargos = Cargo::with('departamento')
            ->when($search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('descripcion', 'like', "%{$search}%")
                      ->orWhereHas('departamento', function ($q) use ($search) {
                          $q->where('nombre', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $departamentos = Departamento::where('estado', true)->orderBy('nombre')->get();

        return view('admin.cargos.index', compact('cargos', 'departamentos', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'departamento_id'          => ['required', 'exists:departamentos,id'],
            'nombre'                   => ['required', 'string', 'max:255'],
            'salario_base_referencial' => ['required', 'numeric', 'min:0'],
            'descripcion'              => ['nullable', 'string'],
            'estado'                   => ['required', 'boolean'],
        ]);

        Cargo::create($validated);

        return redirect()->route('cargos.index')
            ->with('success', 'Cargo registrado correctamente.');
    }

    public function update(Request $request, Cargo $cargo)
    {
        $validated = $request->validate([
            'departamento_id'          => ['required', 'exists:departamentos,id'],
            'nombre'                   => ['required', 'string', 'max:255'],
            'salario_base_referencial' => ['required', 'numeric', 'min:0'],
            'descripcion'              => ['nullable', 'string'],
            'estado'                   => ['required', 'boolean'],
        ]);

        $cargo->update($validated);

        return redirect()->route('cargos.index')
            ->with('success', 'Cargo actualizado correctamente.');
    }

    public function destroy(Cargo $cargo)
    {
        $cargo->delete();

        return redirect()->route('cargos.index')
            ->with('success', 'Cargo eliminado correctamente.');
    }
}
