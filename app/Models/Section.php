<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = ['class_id', 'name', 'slug', 'description'];

    /**
     * Get the class this section belongs to
     */
    public function class()
    {
        return $this->belongsTo(Class_::class, 'class_id', 'id');
    }

    /**
     * Get all students in this section
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
