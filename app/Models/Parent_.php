<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parent_ extends Model
{
    use HasFactory;

    protected $table = 'parents';
    protected $fillable = ['user_id', 'first_name', 'last_name', 'relation', 'mobile', 'email', 'occupation', 'address'];

    /**
     * Get the user associated with this parent
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all students of this parent
     */
    // public function students()
    // {
    //     return $this->belongsToMany(Student::class, 'student_parents');
    // }

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_parents',
            'parent_id',
            'student_id'
        );
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
