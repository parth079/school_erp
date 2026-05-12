<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\Fee;

$student = Student::first();
if ($student) {
    $structures = FeeStructure::where('class_id', $student->class_id)->get();
    foreach ($structures as $structure) {
        Fee::firstOrCreate([
            'student_id' => $student->id,
            'fee_structure_id' => $structure->id,
        ], [
            'amount' => $structure->amount,
            'due_date' => now()->addMonths(1),
            'is_paid' => false,
        ]);
    }
    echo "Fees created for student: " . $student->user->name . "\n";
    echo "Total fees: " . Fee::where('student_id', $student->id)->count() . "\n";
}
?>
