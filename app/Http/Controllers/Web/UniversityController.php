<?php

namespace App\Http\Controllers\Web;

use App\Models\University;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:teacher');
    // }

    public function index(Request $request)
    {
        $universities = $request->user()->universities()->withCount(['sections', 'students'])->get();
        return view('universities.index', compact('universities'));
    }

    public function create()
    {
        return view('universities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $request->user()->universities()->create($request->all());

        return redirect()->route('universities.index')
            ->with('success', 'University created successfully.');
    }

    public function show(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $university->load(['sections', 'levels', 'groups', 'students']);

        return view('universities.show', compact('university'));
    }

    public function edit(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            abort(403);
        }

        return view('universities.edit', compact('university'));
    }

    public function update(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $university->update($request->all());

        return redirect()->route('universities.index')
            ->with('success', 'University updated successfully.');
    }

    public function destroy(Request $request, University $university)
    {
        if ($university->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $university->delete();

        return redirect()->route('universities.index')
            ->with('success', 'University deleted successfully.');
    }
}
