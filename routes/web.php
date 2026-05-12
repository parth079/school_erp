<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\StudyMaterialController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* ---------------- AUTH ---------------- */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::delete('{notification}', [NotificationController::class, 'delete'])->name('notifications.delete');
    });
});

/* -------- HOMEWORK -------- */
Route::middleware(['auth', 'role:super-admin,admin,teacher,student'])->group(function () {
    // View routes
    Route::get('/homework', [HomeworkController::class, 'index'])->name('homework.index');
    
    // Management routes (create must come BEFORE show)
    Route::get('/homework/create', [HomeworkController::class, 'create'])->name('homework.create');
    Route::post('/homework', [HomeworkController::class, 'store'])->name('homework.store');
    
    // Detail routes (show, edit, delete)
    Route::get('/homework/{homework}', [HomeworkController::class, 'show'])->name('homework.show');
    Route::get('/homework/{homework}/edit', [HomeworkController::class, 'edit'])->name('homework.edit');
    Route::put('/homework/{homework}', [HomeworkController::class, 'update'])->name('homework.update');
    Route::delete('/homework/{homework}', [HomeworkController::class, 'destroy'])->name('homework.destroy');
});

/* -------- STUDY MATERIALS -------- */
Route::middleware(['auth', 'role:super-admin,admin,teacher,student'])->group(function () {
    // View routes for all
    Route::get('/study-materials', [StudyMaterialController::class, 'index'])->name('study-materials.index');
    
    // Management routes (protected by controller)
    Route::get('/study-materials/create', [StudyMaterialController::class, 'create'])->name('study-materials.create');
    Route::post('/study-materials', [StudyMaterialController::class, 'store'])->name('study-materials.store');
    Route::get('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'show'])->name('study-materials.show');
    Route::get('/study-materials/{studyMaterial}/download', [StudyMaterialController::class, 'download'])->name('study-materials.download');
    Route::get('/study-materials/{studyMaterial}/edit', [StudyMaterialController::class, 'edit'])->name('study-materials.edit');
    Route::put('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'update'])->name('study-materials.update');
    Route::delete('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'destroy'])->name('study-materials.destroy');
});

/* ---------------- ADMIN ---------------- */
Route::middleware(['auth', 'role:super-admin,admin'])->group(function () {

    Route::resource('students', StudentController::class);

    Route::prefix('academics')->group(function () {
        Route::resource('classes', ClassController::class);
        Route::resource('sections', SectionController::class);
        Route::resource('subjects', SubjectController::class);
    });

    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('/', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/get-students', [AttendanceController::class, 'getStudents'])->name('attendance.get-students');
        Route::get('/report', [AttendanceController::class, 'report'])->name('attendance.report');
    });

    Route::prefix('fees')->group(function () {
        Route::get('/', [FeeController::class, 'index'])->name('fees.index');
        Route::get('/structures', [FeeController::class, 'structures'])->name('fees.structures');
        Route::get('/structures/create', [FeeController::class, 'createStructure'])->name('fees.structures.create');
        Route::post('/structures', [FeeController::class, 'storeStructure'])->name('fees.structures.store');
        Route::get('/collect', [FeeController::class, 'collect'])->name('fees.collect');
        Route::post('/payment', [FeeController::class, 'storePayment'])->name('fees.payment.store');
        Route::get('/report', [FeeController::class, 'report'])->name('fees.report');
    });

    Route::prefix('exams')->group(function () {
        // List and show
        Route::get('/', [ExamController::class, 'index'])->name('exams.index');
        
        // Create and store (must come before {exam} parameterized routes)
        Route::get('/create', [ExamController::class, 'create'])->name('exams.create');
        Route::post('/', [ExamController::class, 'store'])->name('exams.store');
        
        // Custom exam actions
        Route::get('/enter-marks', [ExamController::class, 'enterMarks'])->name('exams.enter-marks');
        Route::post('/store-marks', [ExamController::class, 'storeMarks'])->name('exams.store-marks');
        
        // Show, edit, update, delete (must come AFTER custom routes)
        Route::get('/{exam}', [ExamController::class, 'show'])->name('exams.show');
        Route::get('/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
        Route::put('/{exam}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
        Route::get('/{exam}/results', [ExamController::class, 'results'])->name('exams.results');
    });

    Route::prefix('results')->group(function () {
        Route::get('/', [ResultController::class, 'index'])->name('results.index');
        Route::get('/{student}/card', [ResultController::class, 'card'])->name('results.card');
        Route::get('/{student}/{exam}/pdf', [ResultController::class, 'downloadPDF'])->name('results.pdf');
    });
});

/* ---------------- TEACHER ---------------- */
Route::middleware(['auth', 'role:teacher,super-admin,admin'])->group(function () {

    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('/', [AttendanceController::class, 'store'])->name('attendance.store');
    });

    Route::prefix('exams')->group(function () {
        Route::get('/enter-marks', [ExamController::class, 'enterMarks'])->name('exams.enter-marks');
        Route::post('/store-marks', [ExamController::class, 'storeMarks'])->name('exams.store-marks');
    });
});


/* ---------------- RESULTS ---------------- */ 
Route::middleware(['auth', 'role:super-admin,admin,teacher'])->group(function () {
    Route::resource('results', ResultController::class);

    // Additional custom routes
    Route::get('/results/{student}/card', [ResultController::class, 'card'])
        ->name('results.card');

    Route::get('/results/{student}/{exam}/pdf', [ResultController::class, 'downloadPDF'])
        ->name('results.pdf');
});

/* ---------------- STUDENT ---------------- */
Route::middleware(['auth', 'role:student'])->group(function () {

    Route::get('/attendance/my-report', [AttendanceController::class, 'report'])->name('attendance.my-report');

    Route::get('/fees/my-fees', function () {
    $user = auth()->user();

    // Find student record by linked user_id
    $student = \App\Models\Student::where('user_id', $user->id)->first();

    // If no student record exists, show empty fees page instead of error
    if (!$student) {
        $fees = collect();
        return view('fees.my-fees', compact('fees'));
    }

    // Load fees with related data
    $fees = $student->fees()
        ->with(['feeStructure', 'payments'])
        ->get();

    return view('fees.my-fees', compact('fees'));
    })->name('fees.my-fees');

    Route::get('/results/my-results', function () {
    $user = auth()->user();

    // Find student record using user_id
    $student = \App\Models\Student::where('user_id', $user->id)->first();

    // If no student record exists, return empty results collection
    if (!$student) {
        $results = collect();
        return view('results.my-results', compact('results'));
    }

    // Load student results with exam and subject relations
    $results = $student->results()
        ->with(['exam', 'subject'])
        ->latest()
        ->get();

    return view('results.my-results', compact('results'));
})->name('results.my-results');
});

require __DIR__.'/auth.php';