<?php

namespace App\Http\Controllers\Api\Alumni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Alumni;

class ProfileController extends Controller
{
    public function show()
    {
        $alumni = Auth::user()->alumni->load(['user', 'major', 'batch']);
        return response()->json($alumni);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $alumni = $user->alumni;

        $request->validate([
            'name' => ['required', 'string', 'max:255'], // username
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'current_job' => ['nullable', 'string'],
            'company_name' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'url'],
            'profile_picture' => ['nullable', 'image', 'max:2048'], // Max 2MB
        ]);

        $user->update($request->only('name', 'email'));

        $alumni->update($request->only([
            'full_name', 'phone_number', 'address', 'current_job', 'company_name', 'linkedin_url'
        ]));

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            if ($alumni->profile_picture_url) {
                \Storage::disk('public')->delete($alumni->profile_picture_url);
            }
            $path = $request->file('profile_picture')->store('profile-pictures/alumni', 'public');
            $alumni->update(['profile_picture_url' => $path]);
        }

        return response()->json([
            'message' => 'Profile updated successfully.',
            'alumni' => $alumni->load(['user', 'major', 'batch'])
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Password updated successfully.']);
    }
}