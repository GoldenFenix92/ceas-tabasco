<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Document;
use App\Models\SolicitudCombustible;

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
        return back()->with('success', "Usuario {$status} exitosamente.");
    }
}
