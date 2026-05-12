<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'class_id', 'uploaded_by', 'title', 'description', 'file_path', 'file_type'];

    /**
     * Get the subject associated with this material
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the class associated with this material
     */
    public function class()
    {
        return $this->belongsTo(Class_::class);
    }

    /**
     * Get the user who uploaded this material
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
