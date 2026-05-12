<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Class_ extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ['name', 'slug', 'description'];

    /**
     * Get all sections in this class
     */
    public function sections()
    {
        return $this->hasMany(Section::class,'class_id');
    }

    /**
     * Get all subjects for this class
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class,'class_id');
    }

    /**
     * Get all students in this class
     */
    public function students()
    {
        return $this->hasMany(Student::class,'class_id');
    }

    /**
     * Get fee structures for this class
     */
    public function feeStructures()
    {
        return $this->hasMany(FeeStructure::class);
    }

    /**
     * Get exams for this class
     */
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    /**
     * Get homework for this class
     */
    public function homework()
    {
        return $this->hasMany(Homework::class);
    }

    /**
     * Get study materials for this class
     */
    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class);
    }
}
