<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear caché de roles y permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permissions = [
            // Permisos de usuarios
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.manage-roles',
            'users.manage-permissions',

            // Permisos de contenedores
            'containers.view',
            'containers.create',
            'containers.edit',
            'containers.delete',

            // Permisos de documentos
            'documents.view',
            'documents.create',
            'documents.edit',
            'documents.delete',

            // Permisos de archivos
            'files.view',
            'files.create',
            'files.edit',
            'files.delete',

            // Permisos del sistema
            'system.settings',
            'system.logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles
        $adminRole = Role::create(['name' => 'Administrador']);
        $editorRole = Role::create(['name' => 'Editor']);
        $viewerRole = Role::create(['name' => 'Visualizador']);

        // Asignar todos los permisos al administrador
        $adminRole->givePermissionTo(Permission::all());

        // Asignar permisos al editor
        $editorRole->givePermissionTo([
            'containers.view',
            'containers.create',
            'containers.edit',
            'documents.view',
            'documents.create',
            'documents.edit',
            'files.view',
            'files.create',
            'files.edit',
        ]);

        // Asignar permisos al visualizador
        $viewerRole->givePermissionTo([
            'containers.view',
            'documents.view',
            'files.view',
        ]);

        // Crear usuario administrador por defecto
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@sisav.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('Administrador');

        // Crear usuario editor de ejemplo
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@sisav.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $editor->assignRole('Editor');

        // Crear usuario visualizador de ejemplo
        $viewer = User::create([
            'name' => 'Visualizador',
            'email' => 'viewer@sisav.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $viewer->assignRole('Visualizador');
    }
}
