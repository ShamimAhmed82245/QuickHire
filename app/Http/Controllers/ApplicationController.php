<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Http\Requests\StoreApplicationRequest;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        try{
            $validated = $request->validate([
                'job_id' => 'required|exists:jobs,id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'resume' => 'required|file|mimes:pdf,doc,docx|max:2048'
            ]);
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                'message' => 'Validation error: '.$e->getMessage()
            ], 401);
        }

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $validated['resume'] = $path;
        }

        $application = Application::create($validated);

        return response()->json([
            'message' => 'Application submitted successfully',
            'data' => $application
        ], 201);
    }
}