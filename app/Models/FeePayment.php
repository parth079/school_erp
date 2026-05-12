<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = ['fee_id', 'receipt_number', 'amount_paid', 'payment_date', 'payment_method', 'remarks', 'received_by'];

    protected $casts = [
        'payment_date' => 'date',
    ];

    /**
     * Get the fee associated with this payment
     */
    public function fee()
    {
        return $this->belongsTo(Fee::class);
    }

    /**
     * Get the user who received this payment
     */
    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
