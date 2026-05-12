<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Exam;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ResultController extends Controller
{
    /**
     * Display a listing of results.
     */
    public function index(Request $request): View
    {
        $query = Result::with('exam', 'student.user', 'subject');

        if ($request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->exam_id) {
            $query->where('exam_id', $request->exam_id);
        }

        $results = $query->latest()->paginate(20);
        $students = Student::with('user')->get();
        $exams = Exam::all();

        return view('results.index', compact('results', 'students', 'exams'));
    }

    /**
     * Show the form for creating a new result.
     */
    public function create(): View
    {
        $students = Student::with('user')->get();
        $exams = Exam::all();
        $subjects = Subject::all();

        return view('results.create', compact('students', 'exams', 'subjects'));
    }

    /**
     * Store a newly created result.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id'     => 'required|exists:students,id',
            'exam_id'        => 'required|exists:exams,id',
            'subject_id'     => 'required|exists:subjects,id',
            'obtained_marks' => 'required|numeric|min:0|max:100',
        ]);

        // Prevent duplicate result entries
        $exists = Result::where('student_id', $validated['student_id'])
            ->where('exam_id', $validated['exam_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Result already exists for this student, exam, and subject.');
        }

        $validated['percentage'] = $validated['obtained_marks']; // out of 100
        $validated['grade'] = $this->calculateGrade($validated['percentage']);

        Result::create($validated);

        return redirect()
            ->route('results.index')
            ->with('success', 'Result created successfully.');
    }

    /**
     * Display the specified result.
     */
    public function show(Result $result): View
    {
        $result->load('student.user', 'exam', 'subject');

        return view('results.index', compact('result'));
    }

    /**
     * Show the form for editing the specified result.
     */
    public function edit(Result $result): View
    {
        $students = Student::with('user')->get();
        $exams = Exam::all();
        $subjects = Subject::all();

        return view('results.edit', compact('result', 'students', 'exams', 'subjects'));
    }

    /**
     * Update the specified result.
     */
    public function update(Request $request, Result $result): RedirectResponse
    {
        $validated = $request->validate([
            'student_id'     => 'required|exists:students,id',
            'exam_id'        => 'required|exists:exams,id',
            'subject_id'     => 'required|exists:subjects,id',
            'obtained_marks' => 'required|numeric|min:0|max:100',
        ]);

        // Prevent duplicate result entries except current record
        $exists = Result::where('student_id', $validated['student_id'])
            ->where('exam_id', $validated['exam_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('id', '!=', $result->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Result already exists for this student, exam, and subject.');
        }

        $validated['percentage'] = $validated['obtained_marks']; // out of 100
        $validated['grade'] = $this->calculateGrade($validated['percentage']);

        $result->update($validated);

        return redirect()
            ->route('results.show', $result)
            ->with('success', 'Result updated successfully.');
    }

    /**
     * Remove the specified result.
     */
    public function destroy(Result $result): RedirectResponse
    {
        $result->delete();

        return redirect()
            ->route('results.index')
            ->with('success', 'Result deleted successfully.');
    }

    /**
     * Show result card for a student.
     */
    public function card(Student $student): View
    {
        $exams = Exam::all();
        $selectedExam = null;
        $results = collect();

        if (request('exam_id')) {
            $selectedExam = Exam::find(request('exam_id'));

            $results = $student->results()
                ->where('exam_id', request('exam_id'))
                ->with('subject', 'exam')
                ->get();
        }

        return view('results.card', compact(
            'student',
            'exams',
            'selectedExam',
            'results'
        ));
    }

    /**
     * Generate PDF report card.
     */
    public function downloadPDF(Student $student, Exam $exam)
    {
        $results = $student->results()
            ->where('exam_id', $exam->id)
            ->with('subject')
            ->get();

        // TODO: Implement PDF generation
        return view('results.pdf', compact('student', 'exam', 'results'));
    }

    /**
     * Calculate grade based on percentage.
     */
    private function calculateGrade($percentage): string
    {
        if ($percentage >= 90) {
            return 'A+';
        } elseif ($percentage >= 80) {
            return 'A';
        } elseif ($percentage >= 70) {
            return 'B';
        } elseif ($percentage >= 60) {
            return 'C';
        } elseif ($percentage >= 50) {
            return 'D';
        }

        return 'F';
    }
}