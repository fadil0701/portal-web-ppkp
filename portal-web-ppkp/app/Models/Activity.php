<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'image',
        'category',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'location',
        'organizer',
        'max_participants',
        'fee',
        'requirements',
        'benefits',
        'contact_person',
        'contact_phone',
        'contact_email',
        'is_registration_open',
        'is_featured',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'fee' => 'decimal:2',
        'requirements' => 'array',
        'benefits' => 'array',
        'is_registration_open' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now()->toDateString());
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where('is_registration_open', true);
    }

    public function getIsUpcomingAttribute()
    {
        return $this->start_date >= now()->toDateString();
    }

    public function getIsOngoingAttribute()
    {
        $today = now()->toDateString();
        return $this->start_date <= $today && 
               ($this->end_date === null || $this->end_date >= $today);
    }

    public function getIsPastAttribute()
    {
        return $this->end_date && $this->end_date < now()->toDateString();
    }

    public function getStatusAttribute()
    {
        if ($this->is_past) {
            return 'Selesai';
        } elseif ($this->is_ongoing) {
            return 'Berlangsung';
        } else {
            return 'Akan Datang';
        }
    }

    public function getFormattedStartDateAttribute()
    {
        return $this->start_date->format('d M Y');
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->end_date ? $this->end_date->format('d M Y') : null;
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? Carbon::parse($this->start_time)->format('H:i') : null;
    }

    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? Carbon::parse($this->end_time)->format('H:i') : null;
    }
}