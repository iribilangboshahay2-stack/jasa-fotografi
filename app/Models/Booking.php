<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\BookingStatusLog;
use App\Models\PhotographerSchedule;
use App\Models\BookingStatus;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_code',
        'booking_date',
        'user_id',
        'package_id',
        'schedule_id',
        'booking_status_id',
        'location',
        'notes',
        'admin_notes',
        'cancel_reason',
        'total_price',
        'down_payment',
        'remaining_payment',
        'payment_status',
    ];

    //casts
    protected $casts = [
    'booking_date' => 'datetime',
    'total_price' => 'decimal:2',
    'down_payment' => 'decimal:2',
    'remaining_payment' => 'decimal:2',
    ];

    // relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function schedule()
    {
        return $this->belongsTo(PhotographerSchedule::class, 'schedule_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function review() 
    {
        return $this->hasOne(Review::class);
    }

    public function statusLogs()
    {
    return $this->hasMany(BookingStatusLog::class);
    }

    public function bookingStatus()
    {
        return $this->belongsTo(
            BookingStatus::class,
            'booking_status_id'
        );
    }

    //accessors
    public function getPaymentBalanceAttribute()
    {
        return $this->remaining_payment;
    }

    //helpers
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isUnpaid()
    {
        return $this->payment_status === 'unpaid';
    }

    public function isFinished()
    {
        return $this->bookingStatus &&
            $this->bookingStatus->status_code === 'finished';
    }
    
}
