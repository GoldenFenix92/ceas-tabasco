<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\ProfilePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();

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
                    return back()->withErrors(['photo' => 'notifications.photo_error']);
                }

                // Generate unique filename
                $filename = 'profile-photos/' . uniqid() . '.' . $type;

                // Store the image
                Storage::disk('public')->put($filename, $imageData);

                $user->profile_photo_path = $filename;
            }
        }

        $user->save();

        return back()->with('success', 'notifications.profile_updated');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(ProfilePasswordRequest $request)
    {
        $validated = $request->validated();

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'notifications.password_updated');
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

        return back()->with('success', 'notifications.photo_deleted');
    }
}
