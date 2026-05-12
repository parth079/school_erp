<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'class_id', 'created_by', 'title', 'description', 'instructions', 'assigned_date', 'due_date'];

    protected $casts = [
        'assigned_date' => 'date',
        'due_date' => 'date',
    ];

    /**
     * Get the subject associated with this homework
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the class associated with this homework
     */
    public function class()
    {
        return $this->belongsTo(Class_::class);
    }

    /**
     * Get the user who created this homework
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
