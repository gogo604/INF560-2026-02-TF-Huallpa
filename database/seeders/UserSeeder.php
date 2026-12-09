<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        //Crear permisos del sistema.
        $permissions = [
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            'companies.view',
            'companies.create',
            'companies.update',
            'companies.delete',

            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',

            'job_offers.view',
            'job_offers.create',
            'job_offers.update',
            'job_offers.delete',

            'applications.view',
            'applications.create',
            'applications.update',
            'applications.delete',

            'statistics.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Crear los roles del sistema.
        $roles = [
            'administrador',
            'empresa',
            'estudiante',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // Asignar permisos al administrador.
        $adminstrador = Role::findByName('administrador', 'web');
        $adminstrador->syncPermissions($permissions);

        // Asignar permisos a la empresa.
        $empresa = Role::findByName('empresa', 'web');
        $empresa->syncPermissions([
            'companies.view',
            'companies.update',
            'categories.view',
            'job_offers.view',
            'job_offers.create',
            'job_offers.update',
            'job_offers.delete',
            'applications.view',
            'applications.update',
        ]);

        // asignar permisos al estudiante.
        $estudiante = Role::findByName('estudiante', 'web');
        $estudiante->syncPermissions([
            'companies.view',
            'categories.view',
            'job_offers.view',
            'applications.create',
            'applications.view',
        ]);

        // Crear usuarios de prueba.
        $users = [
            [
                'name' => 'Administrador UniEmpleo',
                'email' => 'admin@uniempleo.test',
                'password' => 'Password123!',
                'phone' => '70000001',
                'role' => 'administrador',
            ],
            [
                'name' => 'Empresa Demo',
                'email' => 'empresa@uniempleo.test',
                'password' => 'Password123!',
                'phone' => '70000002',
                'role' => 'empresa',
            ],
            [
                'name' => 'Estudiante Demo',
                'email' => 'estudiante@uniempleo.test',
                'password' => 'Password123!',
                'phone' => '70000003',
                'role' => 'estudiante',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'phone' => $data['phone'],
                ]
            );

            $user->assignRole($data['role']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
