<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\User;
use App\Models\Booking;
use App\Models\BookingStatus;

class BookingStatusLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_id',
        'updated_by',
        'old_status_id',
        'new_status_id',
        'notes'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function oldStatus()
    {
        return $this->belongsTo(
            BookingStatus::class,
            'old_status_id'
        );
    }

    public function newStatus()
    {
        return $this->belongsTo(
            BookingStatus::class,
            'new_status_id'
        );
    }
}