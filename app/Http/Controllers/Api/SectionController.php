<?php

namespace App\Http\Controllers\Api;

use App\Models\Section;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $sections = $request->user()->sections()->with(['university'])->get();

        return response()->json([
            'success' => true,
            'data' => $sections
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
        ]);

        $section = $request->user()->sections()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $section,
            'message' => 'Section created successfully'
        ], 201);
    }

    public function show(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $section->load(['university', 'levels', 'groups', 'students']);

        return response()->json([
            'success' => true,
            'data' => $section
        ]);
    }

    public function update(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'university_id' => 'sometimes|exists:universities,id',
        ]);

        $section->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $section,
            'message' => 'Section updated successfully'
        ]);
    }

    public function destroy(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $section->delete();

        return response()->json([
            'success' => true,
            'message' => 'Section deleted successfully'
        ]);
    }

    public function getLevels(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $levels = $section->levels;

        return response()->json([
            'success' => true,
            'data' => $levels
        ]);
    }
}
