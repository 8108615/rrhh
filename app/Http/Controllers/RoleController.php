<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $roles = Role::withCount(['permissions', 'users'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.roles.index', compact('roles', 'search', 'perPage'));
    }

    public function create()
    {
        $permisosAgrupados = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return view('admin.roles.create', compact('permisosAgrupados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100', 'unique:roles,name'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create([
            'name'       => strtoupper(trim($validated['name'])),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('roles.index')
            ->with('success', 'Rol "' . $role->name . '" creado y permisos asignados.');
    }

    public function edit(Role $role)
    {
        $permisosAgrupados = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'permisosAgrupados', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100', Rule::unique('roles')->ignore($role->id)],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        if ($role->name !== 'SUPER ADMIN') {
            $role->update(['name' => strtoupper(trim($validated['name']))]);
        }

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('roles.index')
            ->with('success', 'Permisos del rol "' . $role->name . '" actualizados.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'SUPER ADMIN') {
            return back()->with('error', 'El rol SUPER ADMIN está protegido y no puede eliminarse.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'No se puede eliminar este rol porque tiene usuarios asignados.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado correctamente.');
    }
}
