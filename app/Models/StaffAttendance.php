<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use HasFactory;

    protected $table = 'staff_attendance';
    protected $fillable = ['staff_id', 'attendance_date', 'status', 'remarks', 'marked_by'];

    protected $casts = [
        'attendance_date' => 'date',
    ];

    /**
     * Get the staff associated with this attendance
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the user who marked this attendance
     */
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
