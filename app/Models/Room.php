<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'room_number',
        'room_type',
        'description',
        'price_per_night',
        'capacity',
        'available_rooms',
        'images',
        'amenities',
        'is_available'
    ];

    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',
        'is_available' => 'boolean',
        'price_per_night' => 'decimal:2',
        'capacity' => 'integer',
        'available_rooms' => 'integer',
    ];

    // Accessor untuk memastikan amenities selalu array
    public function getAmenitiesAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }

        if (is_array($value)) {
            return $value;
        }

        // Coba decode JSON
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Mutator untuk menyimpan sebagai JSON
    public function setAmenitiesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['amenities'] = json_encode($value);
        } elseif (is_string($value) && !empty($value)) {
            // Jika string, coba parse sebagai JSON atau buat array
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $this->attributes['amenities'] = json_encode($decoded);
            } else {
                // Jika bukan JSON valid, simpan sebagai array dari string
                $this->attributes['amenities'] = json_encode([$value]);
            }
        } else {
            $this->attributes['amenities'] = json_encode([]);
        }
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}