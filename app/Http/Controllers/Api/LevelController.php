<?php

namespace App\Http\Controllers\Api;

use App\Models\Level;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $levels = $request->user()->levels()->with(['university', 'section'])->get();

        return response()->json([
            'success' => true,
            'data' => $levels
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $level = $request->user()->levels()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $level,
            'message' => 'Level created successfully'
        ], 201);
    }

    public function show(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $level->load(['university', 'section', 'groups', 'students']);

        return response()->json([
            'success' => true,
            'data' => $level
        ]);
    }

    public function update(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'university_id' => 'sometimes|exists:universities,id',
            'section_id' => 'sometimes|exists:sections,id',
        ]);

        $level->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $level,
            'message' => 'Level updated successfully'
        ]);
    }

    public function destroy(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $level->delete();

        return response()->json([
            'success' => true,
            'message' => 'Level deleted successfully'
        ]);
    }

    public function getGroups(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $groups = $level->groups;

        return response()->json([
            'success' => true,
            'data' => $groups
        ]);
    }

}
