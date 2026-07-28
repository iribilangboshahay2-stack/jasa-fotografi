<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Booking;
use App\Models\BookingStatusLog;

class BookingStatus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status_code',
        'status_name',
        'sequence',
        'status'
    ];

    //casts
    protected $casts = [
    'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Booking yang sedang menggunakan status ini
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Riwayat sebagai status lama
    public function oldStatusLogs()
    {
        return $this->hasMany(
            BookingStatusLog::class,
            'old_status_id'
        );
    }

    // Riwayat sebagai status baru
    public function newStatusLogs()
    {
        return $this->hasMany(
            BookingStatusLog::class,
            'new_status_id'
        );
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
 
    public function scopeOrdered($query)
    {
        return $query->orderBy('sequence');
    }

    //Helper Method
    public function isFinished()
    {
        return $this->status_code === 'finished';
    }

    public function isCancelled()
    {
        return $this->status_code === 'cancelled';
    }
}