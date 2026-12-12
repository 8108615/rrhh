<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartamentoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $departamentos = Departamento::withCount('cargos')
            ->when($search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('codigo', 'like', "%{$search}%")
                      ->orWhere('descripcion', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.departamentos.index', compact('departamentos', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => ['required', 'string', 'max:255'],
            'codigo'      => ['nullable', 'string', 'max:20', 'unique:departamentos,codigo'],
            'descripcion' => ['nullable', 'string'],
            'estado'      => ['required', 'boolean'],
        ]);

        if (!empty($validated['codigo'])) {
            $validated['codigo'] = strtoupper(trim($validated['codigo']));
        }

        Departamento::create($validated);

        return redirect()->route('departamentos.index')
            ->with('success', 'Departamento creado correctamente.');
    }

    public function update(Request $request, Departamento $departamento)
    {
        $validated = $request->validate([
            'nombre'      => ['required', 'string', 'max:255'],
            'codigo'      => ['nullable', 'string', 'max:20', Rule::unique('departamentos')->ignore($departamento->id)],
            'descripcion' => ['nullable', 'string'],
            'estado'      => ['required', 'boolean'],
        ]);

        if (!empty($validated['codigo'])) {
            $validated['codigo'] = strtoupper(trim($validated['codigo']));
        }

        $departamento->update($validated);

        return redirect()->route('departamentos.index')
            ->with('success', 'Departamento actualizado correctamente.');
    }

    public function destroy(Departamento $departamento)
    {
        $departamento->delete();

        return redirect()->route('departamentos.index')
            ->with('success', 'Departamento eliminado correctamente.');
    }
}
