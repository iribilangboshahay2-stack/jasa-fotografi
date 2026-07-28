<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'booking_id',

        'payment_method_id',

        'payment_code',

        'payment_date',

        'amount',

        'payment_type',

        'payment_status',

        'proof_image',

        'admin_notes',

        'verified_by',

        'verified_at',

        'rejection_reason',

    ];

    protected $casts = [

        'payment_date' => 'datetime',

        'verified_at' => 'datetime',

        'amount' => 'decimal:2',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function verifier()
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isVerified()
    {
        return $this->payment_status === 'verified';
    }

    public function isPending()
    {
        return $this->payment_status === 'pending';
    }

    public function isRejected()
    {
        return $this->payment_status === 'rejected';
    }
}