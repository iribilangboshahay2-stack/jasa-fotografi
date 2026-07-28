<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Photographer;
use App\Models\Booking;

class PhotographerSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'photographer_id',
        'schedule_date',
        'start_time',
        'end_time',
        'schedule_status',
        'notes'
    ];

    //casts
    protected $casts = [
    'schedule_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function photographer()
    {
        return $this->belongsTo(Photographer::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'schedule_id');
    }

    //scopes
    public function scopeAvailable($query)
    {
        return $query->where('schedule_status', 'available');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('schedule_date', today());
    }

    //accessors
    public function getScheduleAttribute()
    {
        return
            $this->schedule_date->format('d M Y')
            .' | '.
            substr($this->start_time, 0, 5)
            .' - '.
            substr($this->end_time, 0, 5);
    }
    }