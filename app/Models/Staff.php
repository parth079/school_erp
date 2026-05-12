<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'designation',
        'department',
        'date_of_birth',
        'gender',
        'mobile',
        'address',
        'date_of_joining',
        'employment_type',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
    ];

    /**
     * Get the user associated with this staff
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all attendance records for this staff
     */
    public function attendance()
    {
        return $this->hasMany(StaffAttendance::class);
    }
}
