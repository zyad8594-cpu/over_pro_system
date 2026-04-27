<?php

namespace App\Http\Controllers\Web;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\University;
use App\Models\Section;
use App\Models\Level;
use App\Models\Group;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:teacher');
    // }

    public function index(Request $request)
    {
        $attendances = $request->user()->attendances()
            ->with(['student', 'university', 'section', 'level', 'group'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $universities = request()->user()->universities;
        $sections = request()->user()->sections;
        $levels = request()->user()->levels;
        $groups = request()->user()->groups;
        $students = request()->user()->students;

        return view('attendances.create', compact('universities', 'sections', 'levels', 'groups', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
            'group_id' => 'required|exists:groups,id',
            'status' => 'required|in:حاضر,غايب,متاخر',
            'date' => 'sometimes|date',
        ]);

        // التحقق من عدم تكرار الحضور
        $existingAttendance = Attendance::where('student_id', $request->student_id)
            ->whereDate('date', $request->date ?? now()->toDateString())
            ->first();

        if ($existingAttendance) {
            return back()->withErrors([
                'student_id' => 'Attendance already recorded for this student today'
            ]);
        }

        $request->user()->attendances()->create($request->all());

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function show(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $attendance->load(['student', 'university', 'section', 'level', 'group']);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $universities = $request->user()->universities;
        $sections = $request->user()->sections;
        $levels = $request->user()->levels;
        $groups = $request->user()->groups;
        $students = $request->user()->students;

        return view('attendances.edit', compact('attendance', 'universities', 'sections', 'levels', 'groups', 'students'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
            'group_id' => 'required|exists:groups,id',
            'status' => 'required|in:حاضر,غايب,متاخر',
            'date' => 'sometimes|date',
        ]);

        $attendance->update($request->all());

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:حاضر,غايب,متاخر',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
            'group_id' => 'required|exists:groups,id',
            'date' => 'sometimes|date',
        ]);

        $date = $request->date ?? now()->toDateString();
        $createdCount = 0;

        DB::transaction(function () use ($request, $date, &$createdCount) {
            foreach ($request->attendances as $attendanceData) {
                $existingAttendance = Attendance::where('student_id', $attendanceData['student_id'])
                    ->whereDate('date', $date)
                    ->first();

                if (!$existingAttendance) {
                    $request->user()->attendances()->create([
                        'student_id' => $attendanceData['student_id'],
                        'university_id' => $request->university_id,
                        'section_id' => $request->section_id,
                        'level_id' => $request->level_id,
                        'group_id' => $request->group_id,
                        'status' => $attendanceData['status'],
                        'date' => $date,
                    ]);
                    $createdCount++;
                }
            }
        });

        return redirect()->route('attendances.index')
            ->with('success', "{$createdCount} attendance records created successfully.");
    }
}
