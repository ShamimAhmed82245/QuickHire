<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\User;

class JobController extends Controller
{

    private function authenticate(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return null;
        }

        $hashedToken = hash('sha256', $token);

        return User::where('api_token', $hashedToken)
            ->where('role', 'admin')
            ->first();
    }

    // Get all jobs
    public function index()
    {
        $jobs = Job::with('categories')->latest()->get();

        return response()->json([
            'status' => true,
            'data' => $jobs
        ]);
    }

    // Get single job
    public function show($id)
    {
        $job = Job::with('categories')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $job
        ]);
    }

    // Create job
    public function store(Request $request)
    {
        $user = $this->authenticate($request);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'is_featured' => 'boolean',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id'
        ]);

        $job = Job::create([
            'title' => $validated['title'],
            'company' => $validated['company'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'is_featured' => $validated['is_featured'] ?? false
        ]);

        // attach categories
        $job->categories()->attach($validated['categories']);

        return response()->json([
            'status' => true,
            'message' => 'Job created successfully',
            'data' => $job->load('categories')
        ], 201);
    }

    // Delete job
    public function destroy(Request $request, $id)
    {
        $user = $this->authenticate($request);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $job = Job::findOrFail($id);

        $job->categories()->detach();
        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'Job deleted successfully'
        ]);
    }
}