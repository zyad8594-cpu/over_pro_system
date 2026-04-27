<?php

namespace App\Http\Controllers\Web;

use App\Models\Student;
use App\Models\University;
use App\Models\Section;
use App\Models\Level;
use App\Models\Group;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:teacher');
    // }

    public function index(Request $request)
    {
        $students = $request->user()->students()->with(['university', 'section', 'level', 'group'])->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $universities = request()->user()->universities;
        $sections = request()->user()->sections;
        $levels = request()->user()->levels;
        $groups = request()->user()->groups;

        return view('students.create', compact('universities', 'sections', 'levels', 'groups'));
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

        $request->user()->students()->create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $student->load(['university', 'section', 'level', 'group', 'attendances']);

        return view('students.show', compact('student'));
    }

    public function edit(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $universities = $request->user()->universities;
        $sections = $request->user()->sections;
        $levels = $request->user()->levels;
        $groups = $request->user()->groups;

        return view('students.edit', compact('student', 'universities', 'sections', 'levels', 'groups'));
    }

    public function update(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'academic_number' => 'required|string|unique:students,academic_number,' . $student->id,
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Request $request, Student $student)
    {
        if ($student->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
