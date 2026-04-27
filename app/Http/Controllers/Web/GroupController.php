<?php

namespace App\Http\Controllers\Web;

use App\Models\Group;
use App\Models\University;
use App\Models\Section;
use App\Models\Level;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $groups = $request->user()->groups()->with(['university', 'section', 'level'])->get();
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $universities = request()->user()->universities;
        $sections = request()->user()->sections;
        $levels = request()->user()->levels;

        return view('groups.create', compact('universities', 'sections', 'levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|integer',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        $request->user()->groups()->create($request->all());

        return redirect()->route('groups.index')
            ->with('success', 'Group created successfully.');
    }

    public function show(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $group->load(['university', 'section', 'level', 'students']);

        return view('groups.show', compact('group'));
    }

    public function edit(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $universities = $request->user()->universities;
        $sections = $request->user()->sections;
        $levels = $request->user()->levels;

        return view('groups.edit', compact('group', 'universities', 'sections', 'levels'));
    }

    public function update(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'number' => 'required|integer',
            'university_id' => 'required|exists:universities,id',
            'section_id' => 'required|exists:sections,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        $group->update($request->all());

        return redirect()->route('groups.index')
            ->with('success', 'Group updated successfully.');
    }

    public function destroy(Request $request, Group $group)
    {
        if ($group->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Group deleted successfully.');
    }
}
