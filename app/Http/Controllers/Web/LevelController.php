<?php

namespace App\Http\Controllers\Web;

use App\Models\Level;
use App\Models\University;
use App\Models\Section;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function index(Request $request)
    {
        $levels = $request->user()->levels()->with(['university', 'section'])->get();
        return view('levels.index', compact('levels'));
    }

    public function create()
    {
        $universities = request()->user()->universities;
        $sections = request()->user()->sections;
        return view('levels.create', compact('universities', 'sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $request->user()->levels()->create($request->all());

        return redirect()->route('levels.index')
            ->with('success', 'Level created successfully.');
    }

    public function show(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $level->load(['university', 'section', 'groups', 'students']);

        return view('levels.show', compact('level'));
    }

    public function edit(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $universities = $request->user()->universities;
        $sections = $request->user()->sections;

        return view('levels.edit', compact('level', 'universities', 'sections'));
    }

    public function update(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $level->update($request->all());

        return redirect()->route('levels.index')
            ->with('success', 'Level updated successfully.');
    }

    public function destroy(Request $request, Level $level)
    {
        if ($level->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $level->delete();

        return redirect()->route('levels.index')
            ->with('success', 'Level deleted successfully.');
    }
}
