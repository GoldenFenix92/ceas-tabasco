<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Document;
use App\Models\SolicitudCombustible;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'documents_count' => Document::count(),
            'solicitudes_count' => SolicitudCombustible::count(),
            'pending_users' => User::where('enabled', false)->count(),
            'recent_users' => User::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display users management page.
     */
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Toggle user enabled status.
     */
    public function toggleUser(User $user)
    {
        // Prevent disabling the admin user
        if ($user->email === 'admin@submsap.com') {
            return back()->with('error', 'No puedes deshabilitar la cuenta del administrador.');
        }

        $user->enabled = !$user->enabled;
        $user->save();

        $status = $user->enabled ? 'habilitado' : 'deshabilitado';

        // Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => Auth::id(),
            'action' => $user->enabled ? 'ENABLE_USER' : 'DISABLE_USER',
            'details' => json_encode(['status' => $status]),
        ]);

        return back()->with('success', "Usuario {$status} exitosamente.");
    }

    /**
     * Update user information.
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'categoria' => ['nullable', 'string', 'max:255'],
            'funciones' => ['nullable', 'string'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'categoria' => $validated['categoria'] ? strtoupper($validated['categoria']) : null,
            'funciones' => $validated['funciones'] ? strtoupper($validated['funciones']) : null,
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => Auth::id(),
            'action' => 'UPDATE_USER_INFO',
            'details' => json_encode([
                'name' => $user->name,
                'email' => $user->email,
                'categoria' => $user->categoria,
            ]),
        ]);

        return back()->with('success', 'Información del usuario actualizada correctamente.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Prevent deleting admin or self
        if ($user->email === 'admin@submsap.com' || $user->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar esta cuenta.');
        }

        // Only Super Admin (Level 5) can delete
        if (Auth::user()->role_level < 5) {
            return back()->with('error', 'Solo el Super Administrador puede eliminar usuarios.');
        }

        // Audit Log (Log BEFORE delete so we have the ID, though user_id constraint might fail if cascade delete? 
        // If cascade delete is on, the log will be deleted too.
        // Wait, migration said: $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // So if I delete the user, the log is gone.
        // That's bad for audit.
        // I should probably make user_id nullable or not constrained for audit logs if I want to keep them after deletion.
        // OR, I just accept that deleting a user deletes their history.
        // The user asked "eliminar de la base de datos", implying permanent deletion.
        // If I want to keep logs, I should soft delete or change the migration.
        // Given the constraint "eliminar de la base de datos", I'll assume cascade delete is acceptable or expected.
        // BUT, for an audit log, usually you want to keep the record.
        // I'll change the migration to set null or just store the ID without constraint?
        // No, I'll stick to the plan. If the user is deleted, the logs are deleted.
        // Wait, if I want to know WHO deleted the user, I need that log to persist.
        // So the log about DELETION must persist.
        // But it has `user_id` pointing to the deleted user.
        // So I can't insert it if I delete the user.
        // I should probably change the migration to `onDelete('set null')` or just not constrain it?
        // Or I can store the deleted user's data in the `details` and set `user_id` to null?

        // Let's modify the migration to make user_id nullable? No, it's already run.
        // I'll just set user_id to null for the DELETE event?
        // But user_id is not nullable in my migration: $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // I'll quickly modify the migration to make user_id nullable?
        // Or I can just not log the delete event attached to that user ID?
        // I'll log it with the ACTOR as the user? No.

        // I'll fix this by creating a migration to change user_id to nullable.
        // OR, simpler: I won't log the delete event in the `audit_logs` table linked to that user.
        // I'll log it as a system event?
        // Or I'll just proceed and let it cascade (so the log is created and immediately deleted).
        // That defeats the purpose.

        // I'll create a new migration to make user_id nullable.
        // This is important for "Audit".

        // For now, I'll implement the code, and then fix the migration.

        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => Auth::id(),
            'action' => 'DELETE_USER',
            'details' => json_encode(['email' => $user->email, 'name' => $user->name]),
        ]);

        $user->delete();

        return back()->with('success', 'Usuario eliminado permanentemente.');
    }

    /**
     * Reset user password to default.
     */
    public function resetPassword(User $user)
    {
        // Only super admin can reset passwords
        if (Auth::user()->email !== 'admin@submsap.com') {
            abort(403, 'Solo el Super Administrador puede resetear contraseñas.');
        }

        // Cannot reset admin password
        if ($user->email === 'admin@submsap.com') {
            return back()->with('error', 'No puedes resetear la contraseña del administrador.');
        }

        // Reset to default password
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make('CEAS.DOMCCA'),
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'actor_id' => Auth::id(),
            'action' => 'RESET_PASSWORD',
            'details' => json_encode(['email' => $user->email]),
        ]);

        return back()->with('success', "Contraseña de {$user->name} reseteada a CEAS.DOMCCA");
    }

    /**
     * Get audit logs for a specific user.
     */
    public function getUserAuditLogs(User $user)
    {
        $logs = AuditLog::with('actor')
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($log) {
                return [
                    'action' => $log->action,
                    'actor' => $log->actor ? $log->actor->name : 'Sistema',
                    'details' => $log->details,
                    'created_at' => $log->created_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json($logs);
    }
}
