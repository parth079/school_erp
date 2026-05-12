<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Class_;
use App\Models\Section;
use App\Models\AcademicSession;
use App\Models\Parent_;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     */
    public function index(): View
    {
        $students = Student::with('user', 'class', 'section')->paginate(20);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(): View
    {
        $classes = Class_::all();
        $sections = Section::all();
        $academicSessions = AcademicSession::all();
        return view('students.create', compact('classes', 'sections', 'academicSessions'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt('password'),
            'phone' => $validated['mobile'],
            'role_id' => \App\Models\Role::where('slug', 'student')->first()->id,
        ]);

        // Generate admission number
        $admissionNumber = 'ADM-' . now()->format('Y') . '-' . str_pad(Student::count() + 1, 5, '0', STR_PAD_LEFT);

        // Create student record
        Student::create([
            'user_id' => $user->id,
            'admission_number' => $admissionNumber,
            'class_id' => $validated['class_id'],
            'section_id' => $validated['section_id'],
            'academic_session_id' => $validated['academic_session_id'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'mobile' => $validated['mobile'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'postal_code' => $validated['postal_code'],
            'admission_status' => 'completed',
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student): View
    {
        $student->load('user', 'class', 'section', 'parents', 'fees', 'attendance', 'results');
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student): View
    {
        $classes = Class_::all();
        $sections = Section::all();
        $academicSessions = AcademicSession::all();
        return view('students.edit', compact('student', 'classes', 'sections', 'academicSessions'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'mobile' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        $student->update($validated);
        $student->user->update([
            'name' => $validated['name'],
            'phone' => $validated['mobile'],
        ]);

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $student->user->delete();
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
