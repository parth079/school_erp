<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = ['class_id', 'name', 'amount', 'frequency', 'description', 'is_active'];

    /**
     * Get the class associated with this fee structure
     */
    public function class()
    {
        return $this->belongsTo(Class_::class);
    }

    /**
     * Get all fees associated with this structure
     */
    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
}
