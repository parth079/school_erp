<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'date_of_birth',
        'gender',
        'mobile',
        'address',
        'qualification',
        'specialization',
        'date_of_joining',
        'employment_type',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
    ];

    /**
     * Get the user associated with the teacher
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all homework created by this teacher
     */
    public function homework()
    {
        return $this->hasMany(Homework::class, 'created_by', 'user_id');
    }

    /**
     * Get all study materials uploaded by this teacher
     */
    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'uploaded_by', 'user_id');
    }
}
