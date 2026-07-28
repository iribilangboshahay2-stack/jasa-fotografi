<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Booking;
use App\Models\PhotographerSchedule;

class Photographer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
        'photo',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function schedules()
    {
        return $this->hasMany(PhotographerSchedule::class);
    }

    public function availableSchedules()
    {
        return $this->hasMany(PhotographerSchedule::class)
                    ->where('schedule_status', 'available');
    }

    public function bookings()
    {
        return $this->hasManyThrough(
            Booking::class,
            PhotographerSchedule::class,
            'photographer_id',
            'schedule_id',
            'id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    public function getPhotoUrlAttribute()
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/default-photographer.png');
    }
}