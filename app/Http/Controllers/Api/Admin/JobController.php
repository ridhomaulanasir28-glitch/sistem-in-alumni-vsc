<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::latest()->paginate(10);
        return response()->json($jobs);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string'],
            'employment_type' => ['nullable', 'string', Rule::in(['Full-time', 'Part-time', 'Internship', 'Contract'])],
            'salary_range' => ['nullable', 'string'],
            'application_deadline' => ['nullable', 'date'],
            'how_to_apply_url' => ['nullable', 'url'],
        ]);

        $job = Job::create([
            'posted_by_user_id' => auth()->id(),
            'title' => $request->title,
            'company_name' => $request->company_name,
            'description' => $request->description,
            'location' => $request->location,
            'employment_type' => $request->employment_type,
            'salary_range' => $request->salary_range,
            'application_deadline' => $request->application_deadline,
            'how_to_apply_url' => $request->how_to_apply_url,
        ]);
        return response()->json($job, 201);
    }

    public function show(Job $job)
    {
        return response()->json($job);
    }

    public function update(Request $request, Job $job)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string'],
            'employment_type' => ['nullable', 'string', Rule::in(['Full-time', 'Part-time', 'Internship', 'Contract'])],
            'salary_range' => ['nullable', 'string'],
            'application_deadline' => ['nullable', 'date'],
            'how_to_apply_url' => ['nullable', 'url'],
        ]);

        $job->update($request->all());
        return response()->json($job);
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return response()->json(['message' => 'Job deleted successfully.']);
    }
}