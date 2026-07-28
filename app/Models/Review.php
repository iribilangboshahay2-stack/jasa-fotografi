<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Booking;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_id',

        'rating',

        'review',

        'is_published',

        'admin_reply',
    ];

    protected $casts = [

        'rating'=>'integer',

        'is_published'=>'boolean',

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

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getStarsAttribute()
    {
        return str_repeat('⭐',$this->rating);
    }

    public function stars()
    {
        return str_repeat('⭐', $this->rating);
    }
}