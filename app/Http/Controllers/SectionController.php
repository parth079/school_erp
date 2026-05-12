<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Class_;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SectionController extends Controller
{
    /**
     * Display a listing of sections.
     */
    public function index(): View
    {
        $sections = Section::with('class')->paginate(20);
        return view('academics.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new section.
     */
    public function create(): View
    {
        $classes = Class_::all();
        return view('academics.sections.create', compact('classes'));
    }

    /**
     * Store a newly created section in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Class_::find($validated['class_id'])->slug . '-section-' . strtoupper($validated['name']);

        Section::create($validated);
        return redirect()->route('sections.index')->with('success', 'Section created successfully!');
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(Section $section): View
    {
        $classes = Class_::all();
        return view('academics.sections.edit', compact('section', 'classes'));
    }

    /**
     * Update the specified section in storage.
     */
    public function update(Request $request, Section $section): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $section->update($validated);
        return redirect()->route('sections.index')->with('success', 'Section updated successfully!');
    }

    /**
     * Remove the specified section from storage.
     */
    public function destroy(Section $section): RedirectResponse
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Section deleted successfully!');
    }
}
