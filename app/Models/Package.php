<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\PackageCategory;
use App\Models\Booking;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'package_category_id',
        'package_name',
        'description',
        'price',
        'duration',
        'edited_photo',
        'max_people',
        'delivery_day',
        'thumbnail',
        'status'
    ];

    //casts
    protected $casts = [
    'price' => 'decimal:2',
    'status' => 'boolean',
    ];

    //relationship
    public function packageCategory()
    {
        return $this->belongsTo(PackageCategory::class);
    }

    //booking relationship
    public function bookings()
    {
        return $this->hasMany(Booking::class);      
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    //accessors
    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('images/default-package.jpg');
    }
    
}
