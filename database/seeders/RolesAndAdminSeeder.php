<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos de Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Lista de Permisos del Sistema RRHH
        $permisos = [
            // Seguridad y Usuarios
            'usuarios.ver', 'usuarios.crear', 'usuarios.editar', 'usuarios.eliminar',
            'roles.ver', 'roles.crear', 'roles.editar', 'roles.eliminar',

            // Estructura Organizacional (Sucursales, Departamentos, Cargos)
            'empresa.ver', 'empresa.gestionar',

            // Empleados / Expedientes
            'empleados.ver', 'empleados.crear', 'empleados.editar', 'empleados.eliminar',

            // Asistencia, Vacaciones y Permisos
            'asistencia.ver', 'asistencia.registrar', 'asistencia.aprobar_permisos',

            // Planillas / Nómina (Bolivia)
            'planillas.ver', 'planillas.generar', 'planillas.aprobar',
            'boletas.ver_propias',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // 2. Crear los 4 Roles
        $superAdminRole  = Role::firstOrCreate(['name' => 'SUPER ADMIN', 'guard_name' => 'web']);
        $gerenteRrhhRole = Role::firstOrCreate(['name' => 'GERENTE RRHH', 'guard_name' => 'web']);
        $analistaRole    = Role::firstOrCreate(['name' => 'ANALISTA RRHH', 'guard_name' => 'web']);
        $empleadoRole    = Role::firstOrCreate(['name' => 'EMPLEADO', 'guard_name' => 'web']);

        // 3. Asignar permisos a cada rol
        $superAdminRole->syncPermissions(Permission::all());

        $gerenteRrhhRole->syncPermissions([
            'usuarios.ver', 'empresa.ver', 'empresa.gestionar',
            'empleados.ver', 'empleados.crear', 'empleados.editar', 'empleados.eliminar',
            'asistencia.ver', 'asistencia.aprobar_permisos',
            'planillas.ver', 'planillas.generar', 'planillas.aprobar',
            'boletas.ver_propias',
        ]);

        $analistaRole->syncPermissions([
            'empresa.ver',
            'empleados.ver', 'empleados.crear', 'empleados.editar',
            'asistencia.ver', 'asistencia.registrar',
            'planillas.ver', 'planillas.generar',
            'boletas.ver_propias',
        ]);

        $empleadoRole->syncPermissions([
            'asistencia.registrar',
            'boletas.ver_propias',
        ]);

        // 4. Crear el usuario SUPER ADMIN: Erick Fernando Morales Gil
        $superAdmin = User::firstOrCreate(
            ['email' => 'erick@gmail.com'],
            [
                'name'     => 'Erick Fernando Morales Gil',
                'ci'       => '8108615 SC',
                'estado'   => true,
                'password' => Hash::make('12345678'),
            ]
        );

        $superAdmin->assignRole($superAdminRole);
    }
}