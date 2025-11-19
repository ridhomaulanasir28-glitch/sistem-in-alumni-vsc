<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::latest()->paginate(10);
        return response()->json($majors);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:majors'],
            'description' => ['nullable', 'string'],
        ]);

        $major = Major::create($request->all());
        return response()->json($major, 201);
    }

    public function show(Major $major)
    {
        return response()->json($major);
    }

    public function update(Request $request, Major $major)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('majors')->ignore($major->id)],
            'description' => ['nullable', 'string'],
        ]);

        $major->update($request->all());
        return response()->json($major);
    }

    public function destroy(Major $major)
    {
        $major->delete();
        return response()->json(['message' => 'Major deleted successfully.']);
    }
}