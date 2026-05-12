<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Class_;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $attendance = Attendance::with('student.user', 'markedBy')->paginate(50);
        return view('attendance.index', compact('attendance'));
    }

    public function create(): View
    {
        $classes = Class_::all();
        $sections = Section::all();
        return view('attendance.create', compact('classes', 'sections'));
    }

    public function getStudents(Request $request): \Illuminate\Http\JsonResponse
    {
        $students = Student::where('section_id', $request->section_id)
            ->with('user')
            ->get(['id', 'user_id', 'roll_number', 'admission_number']);
        return response()->json($students);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,leave',
            'remarks' => 'nullable|array',
        ]);

        $section = Section::find($validated['section_id']);
        $students = $section->students;

        foreach ($students as $student) {
            $status = $validated['attendance'][$student->id] ?? 'absent';
            $remarks = $validated['remarks'][$student->id] ?? null;

            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'status' => $status,
                    'remarks' => $remarks,
                    'marked_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('attendance.index')->with('success', 'Attendance recorded successfully!');
    }
    
    public function report(Request $request): View
    {
        $student = null;
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        if ($request->student_id) {
            $student = Student::find($request->student_id);
            $query = Attendance::where('student_id', $student->id);

            if ($from_date) {
                $query->whereDate('attendance_date', '>=', $from_date);
            }
            if ($to_date) {
                $query->whereDate('attendance_date', '<=', $to_date);
            }

            $attendance = $query->get();
            $percentage = $student->getAttendancePercentage($from_date, $to_date);
        } else {
            $attendance = [];
            $percentage = 0;
        }

        $classes = Class_::all();
        return view('attendance.report', compact('student', 'attendance', 'percentage', 'classes', 'from_date', 'to_date'));
    }
}
