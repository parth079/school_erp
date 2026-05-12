<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_year', 'end_year', 'start_date', 'end_date', 'is_active'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get all classes in this session
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get all exams in this session
     */
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
