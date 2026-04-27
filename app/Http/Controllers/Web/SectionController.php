<?php

namespace App\Http\Controllers\Web;

use App\Models\Section;
use App\Models\University;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:teacher');
    // }

    public function index(Request $request)
    {
        $sections = $request->user()->sections()->with(['university'])->get();
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        $universities = request()->user()->universities;
        return view('sections.create', compact('universities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
        ]);

        $request->user()->sections()->create($request->all());

        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully.');
    }

    public function show(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $section->load(['university', 'levels', 'groups', 'students']);

        return view('sections.show', compact('section'));
    }

    public function edit(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $universities = $request->user()->universities;
        return view('sections.edit', compact('section', 'universities'));
    }

    public function update(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
        ]);

        $section->update($request->all());

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(Request $request, Section $section)
    {
        if ($section->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $section->delete();

        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
