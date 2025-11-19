<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::latest()->paginate(10);
        return response()->json($batches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:batches'],
            'year' => ['required', 'integer', 'digits:4', 'unique:batches'],
            'description' => ['nullable', 'string'],
        ]);

        $batch = Batch::create($request->all());
        return response()->json($batch, 201);
    }

    public function show(Batch $batch)
    {
        return response()->json($batch);
    }

    public function update(Request $request, Batch $batch)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('batches')->ignore($batch->id)],
            'year' => ['required', 'integer', 'digits:4', Rule::unique('batches')->ignore($batch->id)],
            'description' => ['nullable', 'string'],
        ]);

        $batch->update($request->all());
        return response()->json($batch);
    }

    public function destroy(Batch $batch)
    {
        $batch->delete();
        return response()->json(['message' => 'Batch deleted successfully.']);
    }
}