<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada
use Illuminate\Support\Facades\Hash; // Pastikan ini ada
use Illuminate\Validation\ValidationException;
use App\Models\User; // Pastikan ini ada
use App\Models\Alumni; // Pastikan ini ada
// Tambahkan ini jika belum ada untuk Storage
use Illuminate\Support\Facades\Storage; // Penting untuk menghapus gambar lama


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'], // could be email, name, or nim
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->identifier)
                    ->orWhere('name', $request->identifier)
                    ->first();

        // Try to find alumni by NIM
        if (!$user) {
            $alumni = Alumni::where('nim', $request->identifier)->first();
            if ($alumni) {
                $user = $alumni->user;
            }
        }

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => ['The provided credentials do not match our records.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'user_type' => $user->user_type,
                'alumni_id' => $user->isAlumni() ? $user->alumni?->id : null,
                'admin_id' => $user->isAdmin() ? $user->admin?->id : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function user(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'user_type' => $user->user_type,
            'alumni_id' => $user->isAlumni() ? $user->alumni?->id : null,
            'admin_id' => $user->isAdmin() ? $user->admin?->id : null,
        ]);
    }

    // Metode updatePassword yang baru
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Password updated successfully.']);
    }

    // Metode updateProfile yang baru
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'profile_picture' => ['nullable', 'image', 'max:2048'], // Tambahkan validasi untuk gambar
            // user_type dan nim tidak bisa diubah user sendiri, jadi tidak perlu divalidasi di sini
        ];

        // Validasi untuk data spesifik admin/alumni jika mereka mengupdate profil dasar ini
        if ($user->isAdmin()) {
            $rules = array_merge($rules, [
                'full_name' => ['required', 'string', 'max:255'],
                'phone_number' => ['nullable', 'string', 'max:20'],
                'address' => ['nullable', 'string'],
            ]);
        } elseif ($user->isAlumni()) {
            $rules = array_merge($rules, [
                'full_name' => ['required', 'string', 'max:255'],
                'phone_number' => ['nullable', 'string', 'max:20'],
                'address' => ['nullable', 'string'],
                'current_job' => ['nullable', 'string'],
                'company_name' => ['nullable', 'string'],
                'linkedin_url' => ['nullable', 'url'],
            ]);
        }

        $request->validate($rules);

        // Update data di tabel users
        $user->fill($request->only('name', 'email'));
        $user->save();

        // Update detail spesifik berdasarkan user_type
        if ($user->isAdmin() && $user->admin) {
            $user->admin->fill($request->only('full_name', 'phone_number', 'address'));
            $user->admin->save();
            // Handle profile picture for admin
            if ($request->hasFile('profile_picture')) {
                // Hapus gambar lama jika ada
                if ($user->admin->profile_picture_url) {
                    Storage::disk('public')->delete($user->admin->profile_picture_url);
                }
                $path = $request->file('profile_picture')->store('profile-pictures/admins', 'public');
                $user->admin->update(['profile_picture_url' => $path]);
            }
        } elseif ($user->isAlumni() && $user->alumni) {
            $user->alumni->fill($request->only('full_name', 'phone_number', 'address', 'current_job', 'company_name', 'linkedin_url'));
            $user->alumni->save();
            // Handle profile picture for alumni
            if ($request->hasFile('profile_picture')) {
                // Hapus gambar lama jika ada
                if ($user->alumni->profile_picture_url) {
                    Storage::disk('public')->delete($user->alumni->profile_picture_url);
                }
                $path = $request->file('profile_picture')->store('profile-pictures/alumni', 'public');
                $user->alumni->update(['profile_picture_url' => $path]);
            }
        }

        return response()->json(['message' => 'Profile updated successfully.', 'user' => $user->load('admin', 'alumni')]);
    }
}