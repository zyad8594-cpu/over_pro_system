<?php

namespace App\Http\Controllers\Api;

use App\Models\University;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $universities = $request->user()->universities()->withCount(['sections', 'students'])->get();

        return response()->json([
            'success' => true,
            'data' => $universities
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $university = $request->user()->universities()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $university,
            'message' => 'University created successfully'
        ], 201);
    }

    public function show(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $university->load(['sections', 'levels', 'groups', 'students']);

        return response()->json([
            'success' => true,
            'data' => $university
        ]);
    }

    public function update(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $university->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $university,
            'message' => 'University updated successfully'
        ]);
    }

    public function destroy(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $university->delete();

        return response()->json([
            'success' => true,
            'message' => 'University deleted successfully'
        ]);
    }

    public function getSections(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $sections = $university->sections;

        return response()->json([
            'success' => true,
            'data' => $sections
        ]);
    }

}
