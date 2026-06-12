<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Permission;
use App\Models\Role;
use App\Models\AuditLog;

class PermissionController extends Controller
{
    /**
     * Get user permissions for management modal.
     */
    public function getUserPermissions(User $user)
    {
        $allPermissions = Permission::getGroupedByModule();
        $userPermissions = $user->getAllPermissions()->pluck('id')->toArray();
        $directPermissions = $user->permissions()->get();

        // Map direct permissions with granted status
        $directPermissionsMap = [];
        foreach ($directPermissions as $permission) {
            $directPermissionsMap[$permission->id] = $permission->pivot->granted;
        }

        // Get roles with their permissions
        $roles = Role::with('permissions')->orderBy('level', 'desc')->get()->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'level' => $role->level,
                'permissions' => $role->permissions->pluck('id')->toArray(),
            ];
        });

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_level' => $user->role_level,
                'role' => $user->role,
            ],
            'permissions' => $allPermissions,
            'user_permissions' => $userPermissions,
            'direct_permissions' => $directPermissionsMap,
            'roles' => $roles,
        ]);
    }

    /**
     * Update user permissions.
     */
    public function updateUserPermissions(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Prevent modifying admin user from non-admin
        if ($user->email === config('app.admin_email') && auth()->user()->email !== config('app.admin_email')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para modificar al usuario administrador.',
            ], 403);
        }

        $grantedPermissions = $request->input('permissions', []);

        // Get all permission IDs
        $allPermissionIds = Permission::pluck('id')->toArray();

        // Prepare sync data with granted status
        $syncData = [];
        foreach ($allPermissionIds as $permissionId) {
            if (in_array($permissionId, $grantedPermissions)) {
                $syncData[$permissionId] = ['granted' => true];
            }
        }

        // Sync permissions (this will remove permissions not in the array)
        $user->permissions()->sync($syncData);

        // Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => auth()->id(),
            'action' => 'UPDATE_PERMISSIONS',
            'details' => json_encode([
                'permissions_count' => count($grantedPermissions)
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permisos actualizados exitosamente.',
        ]);
    }

    /**
     * Update user level.
     */
    public function updateUserLevel(Request $request, User $user)
    {
        $request->validate([
            'level' => 'required|integer|min:1|max:5',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        // Prevent modifying admin user from non-admin
        if ($user->email === config('app.admin_email') && auth()->user()->email !== config('app.admin_email')) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para modificar al usuario administrador.',
            ], 403);
        }

        $user->update([
            'role_level' => $request->input('level'),
            'role_id' => $request->input('role_id'),
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => auth()->id(),
            'action' => 'UPDATE_LEVEL',
            'details' => json_encode([
                'level' => $request->input('level'),
                'role_id' => $request->input('role_id')
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nivel de usuario actualizado exitosamente.',
        ]);
    }

    /**
     * Get all permissions grouped by module.
     */
    public function index()
    {
        $permissions = Permission::getGroupedByModule();
        return view('admin.permissions.index', compact('permissions'));
    }
}
