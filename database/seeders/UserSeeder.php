<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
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
    }
}
