<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserStorageController extends Controller
{
    /**
     * Display storage management page.
     */
    public function index()
    {
        // Only admin can access
        if (Auth::user()->email !== 'admin@submsap.com') {
            abort(403, 'Acceso denegado.');
        }

        $users = User::where('email', '!=', 'admin@submsap.com')
            ->withCount('documents')
            ->get()
            ->map(function ($user) {
                $user->storage_used_mb = $user->getStorageUsedInMB();
                $user->storage_percentage = $user->getStoragePercentage();
                return $user;
            });

        return view('admin.storage.index', compact('users'));
    }

    /**
     * Update user storage limit.
     */
    public function update(Request $request, User $user)
    {
        // Only admin can modify
        if (Auth::user()->email !== 'admin@submsap.com') {
            abort(403, 'Acceso denegado.');
        }

        $validated = $request->validate([
            'storage_limit_mb' => 'required|integer|min:100|max:1048576', // Min 100MB, Max 1TB
        ]);

        $user->update([
            'storage_limit_mb' => $validated['storage_limit_mb'],
        ]);

        return back()->with('success', "Límite de almacenamiento actualizado para {$user->name}.");
    }
}
