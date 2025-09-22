<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClinicLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'address',
        'city',
        'district',
        'postal_code',
        'phone',
        'email',
        'description',
        'image',
        'latitude',
        'longitude',
        'operating_hours',
        'services',
        'manager_name',
        'manager_phone',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'operating_hours' => 'array',
        'services' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    public function scopeByDistrict($query, $district)
    {
        return $query->where('district', $district);
    }

    public function getFullAddressAttribute()
    {
        return "{$this->address}, {$this->district}, {$this->city}";
    }
}
