<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AlumniController extends Controller
{
    public function index()
    {
        $alumni = Alumni::with(['user', 'major', 'batch'])->latest()->paginate(10);
        return response()->json($alumni);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'nim' => ['required', 'string', 'unique:alumnis'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'graduation_year' => ['required', 'string', 'digits:4'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => 'alumni',
            ]);

            $alumni = Alumni::create([
                'user_id' => $user->id,
                'nim' => $request->nim,
                'full_name' => $request->full_name,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'graduation_year' => $request->graduation_year,
                'major_id' => $request->major_id,
                'batch_id' => $request->batch_id,
            ]);

            DB::commit();
            return response()->json($alumni->load(['user', 'major', 'batch']), 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create alumni.', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(Alumni $alumni)
    {
        return response()->json($alumni->load(['user', 'major', 'batch']));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($alumni->user_id)],
            'password' => ['nullable', 'string', 'min:8'], // Opsional
            'nim' => ['required', 'string', Rule::unique('alumnis')->ignore($alumni->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'graduation_year' => ['required', 'string', 'digits:4'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'current_job' => ['nullable', 'string'],
            'company_name' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'url'],
        ]);

        DB::beginTransaction();
        try {
            $alumni->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? Hash::make($request->password) : $alumni->user->password,
            ]);

            $alumni->update($request->only([
                'nim', 'full_name', 'phone_number', 'address', 'graduation_year', 'major_id', 'batch_id',
                'current_job', 'company_name', 'linkedin_url'
            ]));

            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                if ($alumni->profile_picture_url) {
                    \Storage::disk('public')->delete($alumni->profile_picture_url);
                }
                $path = $request->file('profile_picture')->store('profile-pictures/alumni', 'public');
                $alumni->update(['profile_picture_url' => $path]);
            }


            DB::commit();
            return response()->json($alumni->load(['user', 'major', 'batch']));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to update alumni.', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Alumni $alumni)
    {
        // Deleting alumni will cascade delete the associated user
        $alumni->user->delete();
        return response()->json(['message' => 'Alumni deleted successfully.']);
    }
}