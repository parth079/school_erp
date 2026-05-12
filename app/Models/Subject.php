<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // protected $table = 'subjects';
    protected $fillable = ['class_id', 'name', 'code', 'description', 'credits'];

    /**
     * Get the class this subject belongs to
     */
    public function class()
    {
        return $this->belongsTo(Class_::class);
    }

    /**
     * Get all results for this subject
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get all homework for this subject
     */
    public function homework()
    {
        return $this->hasMany(Homework::class);
    }

    /**
     * Get all study materials for this subject
     */
    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class);
    }
}
