<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Package;

class PackageCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'category_name',
    'description',
    'status'
    ];

    //casts
    protected $casts = [
    'status' => 'boolean',
    ];

    //relationship
    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }



}
