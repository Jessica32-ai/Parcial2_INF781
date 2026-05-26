<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | PERMISOS WEB
        |--------------------------------------------------------------------------
        */

        $webPermissions = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
        ];

        foreach ($webPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PERMISOS API
        |--------------------------------------------------------------------------
        */

        $apiPermissions = [
            'ver productos',
            'confirmar entrega',
        ];

        foreach ($apiPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLES WEB
        |--------------------------------------------------------------------------
        */

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $supervisor = Role::firstOrCreate([
            'name' => 'supervisor',
            'guard_name' => 'web',
        ]);

        $almacenista = Role::firstOrCreate([
            'name' => 'almacenista',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ROL API
        |--------------------------------------------------------------------------
        */

        $repartidor = Role::firstOrCreate([
            'name' => 'repartidor',
            'guard_name' => 'api',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ASIGNAR PERMISOS
        |--------------------------------------------------------------------------
        */

        // admin: acceso total
        $admin->syncPermissions($webPermissions);

        // supervisor
        $supervisor->syncPermissions([
            'ver productos',
            'editar productos',
            'registrar movimiento',
            'aprobar movimiento',
        ]);

        // almacenista
        $almacenista->syncPermissions([
            'ver productos',
            'registrar movimiento',
        ]);

        // repartidor API
        $repartidor->syncPermissions([
            'ver productos',
            'confirmar entrega',
        ]);

        // refrescar caché
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}