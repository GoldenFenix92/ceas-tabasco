<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStorageRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserStorageController extends Controller
{
    /**
     * Display storage management page.
     */
    public function index()
    {
        if (Auth::user()->email !== config('app.admin_email')) {
            abort(403, 'Acceso denegado.');
        }

        $users = User::where('email', '!=', config('app.admin_email'))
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
    public function update(UserStorageRequest $request, User $user)
    {
        if (Auth::user()->email !== config('app.admin_email')) {
            abort(403, 'Acceso denegado.');
        }

        $validated = $request->validated();

        $user->update([
            'storage_limit_mb' => $validated['storage_limit_mb'],
        ]);

        return back()->with('success', "Límite de almacenamiento actualizado para {$user->name}.");
    }
}
