<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $sucursales = Sucursal::when($search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('ciudad', 'like', "%{$search}%")
                      ->orWhere('direccion', 'like', "%{$search}%")
                      ->orWhere('telefono', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.sucursales.index', compact('sucursales', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'    => ['required', 'string', 'max:255'],
            'ciudad'    => ['required', 'string', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono'  => ['nullable', 'string', 'max:25'],
            'estado'    => ['required', 'boolean'],
        ]);

        Sucursal::create($validated);

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal registrada correctamente.');
    }

    public function update(Request $request, Sucursal $sucursal)
    {
        $validated = $request->validate([
            'nombre'    => ['required', 'string', 'max:255'],
            'ciudad'    => ['required', 'string', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono'  => ['nullable', 'string', 'max:25'],
            'estado'    => ['required', 'boolean'],
        ]);

        $sucursal->update($validated);

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Sucursal $sucursal)
    {
        $sucursal->delete();

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal eliminada correctamente.');
    }
}
