<?php

namespace App\Http\Controllers;

use App\Models\StudyMaterial;
use App\Models\Class_;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudyMaterialController extends Controller
{
    /**
     * Display a listing of study materials.
     */
    public function index(): View
    {
        $materials = StudyMaterial::with('subject.class', 'uploadedBy')
            ->latest()
            ->paginate(20);
        return view('study_materials.index', compact('materials'));
    }

    /**
     * Show the form for uploading new material.
     */
    public function create(): View
    {
        // Only admins and teachers can create
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        // dd('CREATE METHOD HIT');
        $classes = Class_::all();
        $subjects = Subject::all();
        return view('study_materials.create', compact('classes', 'subjects'));
    }

    /**
     * Store a newly uploaded material in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Only admins and teachers can store
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx',
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('study_materials', $filename, 'public');

        StudyMaterial::create([
            'subject_id' => $validated['subject_id'],
            'class_id' => $validated['class_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('study-materials.index')->with('success', 'Study material uploaded successfully!');
    }

    /**
     * Display the specified material.
     */
    public function show(StudyMaterial $studyMaterial): View
    {
        $studyMaterial->load('subject', 'class', 'uploadedBy');
        return view('study_materials.show', compact('studyMaterial'));
    }

    /**
     * Remove the specified material from storage.
     */
    public function destroy(StudyMaterial $studyMaterial): RedirectResponse
    {
        // Only admins and teachers can delete
        if (!auth()->user()->hasRole('super-admin') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('teacher')) {
            abort(403, 'Unauthorized access');
        }
        if (file_exists(storage_path('app/public/' . $studyMaterial->file_path))) {
            unlink(storage_path('app/public/' . $studyMaterial->file_path));
        }
        $studyMaterial->delete();
        return redirect()->route('study-materials.index')->with('success', 'Study material deleted successfully!');
    }

    /**
     * Download material
     */
    public function download(StudyMaterial $studyMaterial)
    {
        $filePath = storage_path('app/public/' . $studyMaterial->file_path);
        if (file_exists($filePath)) {
            return response()->download($filePath);
        }
        return back()->with('error', 'File not found!');
    }
}
