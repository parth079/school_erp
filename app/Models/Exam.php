<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'class_id', 'academic_session_id', 'start_date', 'end_date', 'description'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the class associated with this exam
     */
    public function class()
    {
        return $this->belongsTo(Class_::class);
    }

    /**
     * Get the academic session associated with this exam
     */
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /**
     * Get all results for this exam
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
