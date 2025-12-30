<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'location',
        'price_per_night',
        'stars',
        'amenities',
        'images',
        'featured_image',
        'is_featured',
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'price_per_night' => 'decimal:2',
        'stars' => 'integer',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
