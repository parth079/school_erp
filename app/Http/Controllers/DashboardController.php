<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\Result;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
            $data = [
                'total_students' => Student::count(),
                'total_teachers' => Teacher::count(),
                'total_staff' => Staff::count(),
                'total_fees' => Fee::sum('amount'),
                'total_fees_collected' => FeePayment::sum('amount_paid'),
                'pending_fees' => Fee::where('is_paid', false)->sum('amount'),
            ];
        } elseif ($user->hasRole('student')) {
            $student = $user->student;
            $data = [
                'student' => $student,
                'attendance_percentage' => $student?->getAttendancePercentage(),
                'pending_fees' => $student?->fees()->where('is_paid', false)->sum('amount'),
                'results' => $student?->results()->latest()->take(5)->get(),
            ];
        } elseif ($user->hasRole('teacher')) {
            $data = [
                'teacher' => $user->teacher,
                'total_classes' => 0, // Will be calculated based on assignments
            ];
        }

        return view('dashboard.index', $data);
    }
}
