<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staycation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'location',
        'price_per_night',
        'capacity',
        'bedrooms',
        'bathrooms',
        'amenities',
        'image',
        'is_available'
    ];

    protected $casts = [
        'amenities' => 'array',
        'is_available' => 'boolean',
        'price_per_night' => 'decimal:2'
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_night, 0, ',', '.');
    }

    /**
     * Get amenities as array - handle both string and array
     */
    public function getAmenitiesArrayAttribute()
    {
        if (is_array($this->amenities)) {
            return $this->amenities;
        }
        
        if (is_string($this->amenities)) {
            return json_decode($this->amenities, true) ?: [];
        }
        
        return [];
    }
}