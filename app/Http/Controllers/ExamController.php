<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Class_;
use App\Models\AcademicSession;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ExamController extends Controller
{
    /**
     * Display a listing of exams.
     */
    public function index(): View
    {
        $exams = Exam::with('class', 'academicSession')->paginate(20);
        return view('exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new exam.
     */
    public function create(): View
    {
        $classes = Class_::all();
        $academicSessions = AcademicSession::all();
        return view('exams.create', compact('classes', 'academicSessions'));
    }

    /**
     * Store a newly created exam in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        Exam::create($validated);
        return redirect()->route('exams.index')->with('success', 'Exam created successfully!');
    }

    /**
     * Show form for entering marks
     */
    public function enterMarks(Request $request): View
    {
        $exams = Exam::all();
        $subjects = [];
        $students = [];

        if ($request->exam_id) {
            $exam = Exam::find($request->exam_id);
            $subjects = Subject::where('class_id', $exam->class_id)->get();
            $students = Student::where('class_id', $exam->class_id)->with('user')->get();
        }

        return view('exams.enter_marks', compact('exams', 'subjects', 'students'));
    }

    /**
     * Store marks
     */
    public function storeMarks(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
            'marks.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $exam = Exam::find($validated['exam_id']);
        $subject = Subject::find($validated['subject_id']);

        foreach ($validated['marks'] as $studentId => $marks) {
            if ($marks !== null && $marks !== '') {
                $result = Result::create([
                    'exam_id' => $validated['exam_id'],
                    'student_id' => $studentId,
                    'subject_id' => $validated['subject_id'],
                    'obtained_marks' => $marks,
                    'total_marks' => 100,
                ]);
                
                $result->calculateGrade()->save();
            }
        }

        return redirect()->route('exams.index')->with('success', 'Marks entered successfully!');
    }

    /**
     * Show exam results
     */
    public function results(Exam $exam): View
    {
        $results = Result::where('exam_id', $exam->id)
            ->with(['student.user', 'subject'])
            ->get();

        $exam->load('class', 'academicSession');

        return view('exams.results', compact('exam', 'results'));
    }
}
