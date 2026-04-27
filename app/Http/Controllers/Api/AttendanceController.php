<?php

namespace App\Http\Controllers\Api;

use App\Models\Attendance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function index(Request $request)
    {
        $attendances = $request->user()->attendances()
            ->with(['student', 'university', 'section', 'level', 'group'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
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

        // التحقق من عدم تكرار الحضور لنفس الطالب في نفس اليوم
        $existingAttendance = Attendance::where('student_id', $request->student_id)
            ->whereDate('date', $request->date ?? now()->toDateString())
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already recorded for this student today'
            ], 422);
        }

        $attendance = $request->user()->attendances()->create($request->all());

        return response()->json([
            'success' => true,
            'data' => $attendance,
            'message' => 'Attendance recorded successfully'
        ], 201);
    }

    public function show(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $attendance->load(['student', 'university', 'section', 'level', 'group']);

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'student_id' => 'sometimes|exists:students,id',
            'university_id' => 'sometimes|exists:universities,id',
            'section_id' => 'sometimes|exists:sections,id',
            'level_id' => 'sometimes|exists:levels,id',
            'group_id' => 'sometimes|exists:groups,id',
            'status' => 'sometimes|in:حاضر,غايب,متاخر',
            'date' => 'sometimes|date',
        ]);

        $attendance->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $attendance,
            'message' => 'Attendance updated successfully'
        ]);
    }

    public function destroy(Request $request, Attendance $attendance)
    {
        if ($attendance->teacher_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Attendance deleted successfully'
        ]);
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
        $createdAttendances = [];

        DB::transaction(function () use ($request, $date, &$createdAttendances) {
            foreach ($request->attendances as $attendanceData) {
                // التحقق من عدم تكرار الحضور
                $existingAttendance = Attendance::where('student_id', $attendanceData['student_id'])
                    ->whereDate('date', $date)
                    ->first();

                if (!$existingAttendance) {
                    $attendance = $request->user()->attendances()->create([
                        'student_id' => $attendanceData['student_id'],
                        'university_id' => $request->university_id,
                        'section_id' => $request->section_id,
                        'level_id' => $request->level_id,
                        'group_id' => $request->group_id,
                        'status' => $attendanceData['status'],
                        'date' => $date,
                    ]);

                    $createdAttendances[] = $attendance;
                }
            }
        });

        return response()->json([
            'success' => true,
            'data' => $createdAttendances,
            'message' => 'Attendances recorded successfully'
        ], 201);
    }

    public function getByDate(Request $request, $date)
    {
        $attendances = $request->user()->attendances()
            ->with(['student', 'university', 'section', 'level', 'group'])
            ->whereDate('date', $date)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
    }

    public function statistics(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'group_id' => 'sometimes|exists:groups,id',
        ]);

        $query = $request->user()->attendances()->whereBetween('date', [$request->start_date, $request->end_date]);

        if ($request->has('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        $statistics = $query->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $statistics
        ]);
    }
}
