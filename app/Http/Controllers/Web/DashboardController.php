<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:teacher');
    // }

    public function index(Request $request)
    {
        $teacher = $request->user();

        $stats = [
            'universities_count' => $teacher->universities()->count(),
            'sections_count' => $teacher->sections()->count(),
            'students_count' => $teacher->students()->count(),
            'today_attendances' => $teacher->attendances()
                ->whereDate('created_at', today())
                ->count()
        ];

        $recent_attendances = $teacher->attendances()
            ->with(['student', 'university', 'section'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact('stats', 'recent_attendances'));
    }
}
