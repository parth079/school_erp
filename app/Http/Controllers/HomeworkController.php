<?php

namespace App\Http\Controllers;

use App\Models\Homework;
use App\Models\Class_;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HomeworkController extends Controller
{
    /**
     * Display a listing of homework.
     */
    public function index(): View
    {
        $homework = Homework::with('subject.class', 'createdBy')
            ->latest()
            ->paginate(20);
        return view('homework.index', compact('homework'));
    }

    /**
     * Show the form for creating new homework.
     */
    public function create(): View
    {
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $classes = Class_::all();
        $subjects = Subject::all();
        return view('homework.create', compact('classes', 'subjects'));
    }

    /**
     * Store a newly created homework in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'assigned_date' => 'required|date',
            'due_date' => 'required|date|after:assigned_date',
        ]);

        $validated['created_by'] = auth()->id();

        Homework::create($validated);
        return redirect()->route('homework.index')->with('success', 'Homework assigned successfully!');
    }

    /**
     * Display the specified homework.
     */
    public function show(Homework $homework): View
    {
        $homework->load('subject', 'class', 'createdBy');
        return view('homework.show', compact('homework'));
    }

    /**
     * Show the form for editing the specified homework.
     */
    public function edit(Homework $homework): View
    {
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $classes = Class_::all();
        $subjects = Subject::all();
        return view('homework.edit', compact('homework', 'classes', 'subjects'));
    }

    /**
     * Update the specified homework in storage.
     */
    public function update(Request $request, Homework $homework): RedirectResponse
    {
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'assigned_date' => 'required|date',
            'due_date' => 'required|date',
        ]);

        $homework->update($validated);
        return redirect()->route('homework.show', $homework)->with('success', 'Homework updated successfully!');
    }

    /**
     * Remove the specified homework from storage.
     */
    public function destroy(Homework $homework): RedirectResponse
    {
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $homework->delete();
        return redirect()->route('homework.index')->with('success', 'Homework deleted successfully!');
    }
}
