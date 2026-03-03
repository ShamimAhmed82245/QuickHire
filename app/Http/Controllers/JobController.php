<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\User;
use App\Http\Requests\StoreJobRequest;

class JobController extends Controller
{
    private function authenticate(Request $request)
    {
        $token = $request->bearerToken();
        \Log::info('Token received: '.$token);

        // if (!$token) {
        //     return null;
        // }

        $hashedToken = hash('sha256', $token);
        $user = User::where('api_token', $hashedToken)->where('role','admin')->first();
        \Log::info('User found: '.($user ? $user->email : 'none'));
        return $user;
    }

    public function index()
    {
        return response()->json(Job::all());
    }

    public function show($id)
    {
        $job = Job::findOrFail($id);
        return response()->json($job);
    }

    public function store(Request $request)
    {

        $user = $this->authenticate($request);

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
                'user' => $user
            ], 401);
        }
        try{
            $validated=$request->validate([
                'title' => 'required|string|max:255',
                'company' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'description' => 'required|string'
            ]);
        }catch(\Exception $e){
            return response()->json([
                'statuus' => false,
                'message' => 'Validation error: '.$e->getMessage()
            ], 401);
        }
        

        $job = Job::create([
            'title' => $validated['title'],
            'company' => $validated['company'],
            'location' => $validated['location'],
            'category' => $validated['category'],
            'description' => $validated['description']
        ]);
        return response()->json($job, 201);
    }

    public function destroy(Request $request, $id)
    {
        $user = $this->authenticate($request);

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $job = Job::findOrFail($id);
        $job->delete();

        return response()->json([
            'message' => 'Job deleted successfully'
        ]);
    }
}