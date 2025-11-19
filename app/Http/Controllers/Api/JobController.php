<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = Job::latest()->paginate(10); // Optionally filter and search
        return response()->json($jobs);
    }

    public function show(Job $job)
    {
        return response()->json($job);
    }
}