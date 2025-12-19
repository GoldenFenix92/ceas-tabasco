<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'funciones' => ['nullable', 'string'],
        ]);

        // Find basic role (Level 1)
        $basicRole = \App\Models\Role::where('level', 1)->first();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'enabled' => false, // Disabled by default
            'role_level' => 1,
            'role_id' => $basicRole ? $basicRole->id : null,
            'categoria' => $validated['categoria'] ? strtoupper($validated['categoria']) : null,
            'funciones' => $validated['funciones'] ? strtoupper($validated['funciones']) : null,
        ]);

        // Do NOT login the user automatically
        // Auth::login($user);

        return redirect()->route('login')->with('status', 'Registro exitoso. Tu cuenta ha sido creada pero está deshabilitada. Por favor, contacta al administrador para activarla.');
    }
}
