<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admission_number',
        'roll_number',
        'class_id',
        'section_id',
        'academic_session_id',
        'date_of_birth',
        'gender',
        'mobile',
        'address',
        'city',
        'state',
        'postal_code',
        'documents',
        'admission_status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user associated with the student
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the class this student belongs to
     */
    public function class()
    {
        return $this->belongsTo(Class_::class,'class_id');
    }

    /**
     * Get the section this student belongs to
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the academic session this student belongs to
     */
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /**
     * Get all attendance records for this student
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all fees for this student
     */
    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    /**
     * Get all results for this student
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get all parents of this student
     */
    // public function parents()
    // {
    //     return $this->belongsToMany(Parent_::class, 'student_parents');
    // }

    public function parents()
    {
        return $this->belongsToMany(
            Parent_::class,
            'student_parents',
            'student_id',
            'parent_id'
        );
    }

    /**
     * Get attendance percentage
     */
    public function getAttendancePercentage($fromDate = null, $toDate = null)
    {
        $query = $this->attendance()->where('status', 'present');
        
        if ($fromDate) {
            $query->whereDate('attendance_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('attendance_date', '<=', $toDate);
        }

        $presentCount = $query->count();
        $totalCount = $this->attendance()->when($fromDate, function($q) use ($fromDate) {
            return $q->whereDate('attendance_date', '>=', $fromDate);
        })->when($toDate, function($q) use ($toDate) {
            return $q->whereDate('attendance_date', '<=', $toDate);
        })->count();

        return $totalCount > 0 ? ($presentCount / $totalCount) * 100 : 0;
    }
}
