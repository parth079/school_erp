<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id', 'student_id', 'subject_id', 'obtained_marks', 'total_marks', 'percentage', 'grade', 'remarks'];

    /**
     * Get the exam associated with this result
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the student associated with this result
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the subject associated with this result
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Calculate and update percentage and grade
     */
    public function calculateGrade()
    {
        if ($this->total_marks > 0) {
            $this->percentage = ($this->obtained_marks / $this->total_marks) * 100;
            
            // Grade calculation
            if ($this->percentage >= 90) {
                $this->grade = 'A';
            } elseif ($this->percentage >= 80) {
                $this->grade = 'B';
            } elseif ($this->percentage >= 70) {
                $this->grade = 'C';
            } elseif ($this->percentage >= 60) {
                $this->grade = 'D';
            } else {
                $this->grade = 'F';
            }
        }
        return $this;
    }
}
