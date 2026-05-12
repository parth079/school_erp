<?php

namespace App\Http\Controllers;

use App\Models\Class_;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ClassController extends Controller
{
    /**
     * Display a listing of classes.
     */
    public function index(): View
    {
        $classes = Class_::paginate(20);
        return view('academics.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create(): View
    {
        return view('academics.classes.create');
    }

    /**
     * Store a newly created class in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:classes',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = strtolower(str_replace(' ', '-', $validated['name']));

        Class_::create($validated);
        return redirect()->route('classes.index')->with('success', 'Class created successfully!');
    }

    /**
     * Display the specified class.
     */
    public function show(Class_ $class): View
    {
        $class->load('sections', 'subjects', 'students');
        return view('academics.classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(Class_ $class): View
    {
        return view('academics.classes.edit', compact('class'));
    }

    /**
     * Update the specified class in storage.
     */
    public function update(Request $request, Class_ $class): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = strtolower(str_replace(' ', '-', $validated['name']));
        $class->update($validated);

        return redirect()->route('classes.show', $class)->with('success', 'Class updated successfully!');
    }

    /**
     * Remove the specified class from storage.
     */
    public function destroy(Class_ $class): RedirectResponse
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted successfully!');
    }
}
