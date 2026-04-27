<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $students = $request->user()->students()->with(['university', 'section', 'level', 'group'])->get();

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_number' => 'required|string|unique:students',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        $student = $request->user()->students()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $student,
            'message' => 'Student created successfully'
        ], 201);
    }

    public function show(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $student->load(['university', 'section', 'level', 'group', 'attendances']);

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }

    public function update(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'academic_number' => 'sometimes|string|unique:students,academic_number,' . $student->id,
            'university_id' => 'sometimes|exists:universities,id',
            'section_id' => 'sometimes|exists:sections,id',
            'level_id' => 'sometimes|exists:levels,id',
            'group_id' => 'sometimes|exists:groups,id',
        ]);

        $student->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $student,
            'message' => 'Student updated successfully'
        ]);
    }

    public function destroy(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
    }

    public function findByAcademicNumber(Request $request, $academicNumber)
    {
        $student = $request->user()->students()
            ->with(['university', 'section', 'level', 'group'])
            ->where('academic_number', $academicNumber)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }
}
