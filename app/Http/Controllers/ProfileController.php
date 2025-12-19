<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'string'], // Changed to string to accept base64
            'trash_retention_days' => ['required', 'integer', 'min:1', 'max:30'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'funciones' => ['nullable', 'string'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->trash_retention_days = $validated['trash_retention_days'];
        $user->categoria = $validated['categoria'] ? strtoupper($validated['categoria']) : null;
        $user->funciones = $validated['funciones'] ? strtoupper($validated['funciones']) : null;

        // Handle cropped photo (base64)
        if ($request->filled('photo')) {
            // Delete old photo if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Decode base64 image
            $imageData = $request->input('photo');

            // Remove data:image/jpeg;base64, or similar prefix
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif

                if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
                    return back()->withErrors(['photo' => 'Formato de imagen inválido.']);
                }

                $imageData = base64_decode($imageData);

                if ($imageData === false) {
                    return back()->withErrors(['photo' => 'Error al procesar la imagen.']);
                }

                // Generate unique filename
                $filename = 'profile-photos/' . uniqid() . '.' . $type;

                // Store the image
                Storage::disk('public')->put($filename, $imageData);

                $user->profile_photo_path = $filename;
            }
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }

    /**
     * Delete the user's profile photo.
     */
    public function deletePhoto()
    {
        $user = Auth::user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
        }

        return back()->with('success', 'Foto de perfil eliminada.');
    }
}
