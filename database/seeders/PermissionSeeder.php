<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Módulo Admin
            [
                'name' => 'manage_users',
                'display_name' => 'Gestionar Usuarios',
                'description' => 'Crear, editar, eliminar y gestionar usuarios',
                'module' => 'admin',
            ],
            [
                'name' => 'manage_roles',
                'display_name' => 'Gestionar Roles',
                'description' => 'Crear y gestionar roles del sistema',
                'module' => 'admin',
            ],
            [
                'name' => 'manage_permissions',
                'display_name' => 'Gestionar Permisos',
                'description' => 'Asignar y gestionar permisos',
                'module' => 'admin',
            ],
            [
                'name' => 'view_dashboard_admin',
                'display_name' => 'Ver Dashboard Administrativo',
                'description' => 'Acceso al panel de administración',
                'module' => 'admin',
            ],
            [
                'name' => 'manage_database',
                'display_name' => 'Gestionar Base de Datos',
                'description' => 'Respaldo, restauración y gestión de la base de datos',
                'module' => 'admin',
            ],

            // Módulo Documentos
            [
                'name' => 'view_documents',
                'display_name' => 'Ver Documentos',
                'description' => 'Ver documentos propios y compartidos',
                'module' => 'documents',
            ],
            [
                'name' => 'create_documents',
                'display_name' => 'Crear Documentos',
                'description' => 'Subir y crear nuevos documentos',
                'module' => 'documents',
            ],
            [
                'name' => 'edit_documents',
                'display_name' => 'Editar Documentos',
                'description' => 'Modificar documentos existentes',
                'module' => 'documents',
            ],
            [
                'name' => 'delete_documents',
                'display_name' => 'Eliminar Documentos',
                'description' => 'Eliminar documentos',
                'module' => 'documents',
            ],
            [
                'name' => 'share_documents',
                'display_name' => 'Compartir Documentos',
                'description' => 'Compartir documentos con otros usuarios',
                'module' => 'documents',
            ],

            // Módulo Combustible
            [
                'name' => 'view_fuel_requests',
                'display_name' => 'Ver Solicitudes de Combustible',
                'description' => 'Ver solicitudes de combustible',
                'module' => 'combustible',
            ],
            [
                'name' => 'create_fuel_requests',
                'display_name' => 'Crear Solicitudes de Combustible',
                'description' => 'Crear nuevas solicitudes de combustible',
                'module' => 'combustible',
            ],
            [
                'name' => 'manage_drivers',
                'display_name' => 'Gestionar Choferes',
                'description' => 'Administrar información de choferes',
                'module' => 'combustible',
            ],
            [
                'name' => 'manage_units',
                'display_name' => 'Gestionar Unidades',
                'description' => 'Administrar unidades vehiculares',
                'module' => 'combustible',
            ],
            [
                'name' => 'manage_departments',
                'display_name' => 'Gestionar Áreas Solicitantes',
                'description' => 'Administrar áreas solicitantes',
                'module' => 'combustible',
            ],
            [
                'name' => 'manage_executives',
                'display_name' => 'Gestionar Directivos',
                'description' => 'Administrar información de directivos',
                'module' => 'combustible',
            ],

            // Módulo Reportes
            [
                'name' => 'view_reports',
                'display_name' => 'Ver Reportes',
                'description' => 'Ver reportes del sistema',
                'module' => 'reports',
            ],
            [
                'name' => 'generate_reports',
                'display_name' => 'Generar Reportes',
                'description' => 'Generar y exportar reportes',
                'module' => 'reports',
            ],
            [
                'name' => 'import_excel',
                'display_name' => 'Importar Excel',
                'description' => 'Importar datos desde archivos Excel',
                'module' => 'reports',
            ],
            [
                'name' => 'view_failure_reports',
                'display_name' => 'Ver Reporte de Fallos',
                'description' => 'Acceso al módulo de reporte de fallos',
                'module' => 'reports',
            ],

            // Módulo Oficialía de Partes
            [
                'name' => 'view_oficialia_partes',
                'display_name' => 'Ver Oficialía de Partes',
                'description' => 'Acceso al módulo de oficialía de partes',
                'module' => 'oficialia_partes',
            ],
            [
                'name' => 'generate_oficialia_partes_pdf',
                'display_name' => 'Generar PDF Oficialía',
                'description' => 'Generar formatos de control de correspondencia',
                'module' => 'oficialia_partes',
            ],
        ];

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }

        // Assign all permissions to Super Admin role
        $superAdminRole = Role::where('name', 'Super Administrador')->first();
        if ($superAdminRole) {
            $allPermissions = Permission::all();
            $superAdminRole->permissions()->sync($allPermissions->pluck('id'));
        }

        // Assign basic permissions to Usuario Básico role
        $basicUserRole = Role::where('name', 'Usuario Básico')->first();
        if ($basicUserRole) {
            $basicPermissions = Permission::whereIn('name', [
                'view_documents',
                'create_documents',
                'view_fuel_requests',
                'create_fuel_requests',
            ])->get();
            $basicUserRole->permissions()->sync($basicPermissions->pluck('id'));
        }

        // Update admin user with Super Admin role
        $adminUser = \App\Models\User::where('email', 'admin@submsap.com')->first();
        if ($adminUser && $superAdminRole) {
            $adminUser->update([
                'role_id' => $superAdminRole->id,
                'role_level' => 5,
            ]);
        }
    }
}
