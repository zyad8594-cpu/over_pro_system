<?php

namespace App\Http\Controllers\Api;

use App\Models\Group;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $groups = $request->user()->groups()->with(['university', 'section', 'level'])->get();

        return response()->json([
            'success' => true,
            'data' => $groups
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|integer',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        $group = $request->user()->groups()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $group,
            'message' => 'Group created successfully'
        ], 201);
    }

    public function show(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $group->load(['university', 'section', 'level', 'students']);

        return response()->json([
            'success' => true,
            'data' => $group
        ]);
    }

    public function update(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'number' => 'sometimes|integer',
            'university_id' => 'sometimes|exists:universities,id',
            'section_id' => 'sometimes|exists:sections,id',
            'level_id' => 'sometimes|exists:levels,id',
        ]);

        $group->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $group,
            'message' => 'Group updated successfully'
        ]);
    }

    public function destroy(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $group->delete();

        return response()->json([
            'success' => true,
            'message' => 'Group deleted successfully'
        ]);
    }

    public function getStudents(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $students = $group->students;

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }
}
