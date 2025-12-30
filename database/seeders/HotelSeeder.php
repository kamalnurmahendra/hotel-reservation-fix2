<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // Create a sample hotel
        $hotel = Hotel::create([
            'name' => 'Grand Hotel Jakarta',
            'slug' => 'grand-hotel-jakarta',
            'description' => 'A luxurious 5-star hotel in the heart of Jakarta, offering world-class amenities and exceptional service.',
            'location' => 'Jakarta, Indonesia',
            'price_per_night' => 800000.00,
            'stars' => 5,
            'amenities' => json_encode(['Free WiFi', 'Swimming Pool', 'Fitness Center', 'Spa', 'Restaurant', 'Room Service', 'Concierge']),
            'images' => json_encode(['https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&h=600&fit=crop']),
            'featured_image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&h=600&fit=crop',
            'is_featured' => true,
        ]);

        $rooms = [
            [
                'hotel_id' => $hotel->id,
                'room_number' => '101',
                'room_type' => 'Standard Room',
                'description' => 'Comfortable standard room with all basic amenities. Perfect for budget travelers.',
                'price_per_night' => 500000.00,
                'capacity' => 2,
                'available_rooms' => 5,
                'images' => ['/assets/img/standard.jpg'],
                'amenities' => ['Free WiFi', 'TV', 'Air Conditioning', 'Private Bathroom', 'Daily Cleaning'],
                'is_available' => true,
            ],
            [
                'hotel_id' => $hotel->id,
                'room_number' => '102',
                'room_type' => 'Deluxe Room',
                'description' => 'Spacious deluxe room with queen bed and city view. Includes mini-bar and coffee maker.',
                'price_per_night' => 750000.00,
                'capacity' => 2,
                'available_rooms' => 3,
                'images' => ['/assets/img/deluxe.jpg'],
                'amenities' => ['Free WiFi', 'Smart TV', 'Air Conditioning', 'Mini-bar', 'Coffee Maker', 'City View', 'Room Service'],
                'is_available' => true,
            ],
            [
                'hotel_id' => $hotel->id,
                'room_number' => '201',
                'room_type' => 'Family Suite',
                'description' => 'Large suite perfect for families. Two bedrooms and a living area.',
                'price_per_night' => 1000000.00,
                'capacity' => 4,
                'available_rooms' => 2,
                'images' => ['/assets/img/family.jpg'],
                'amenities' => ['Free WiFi', '2 TVs', 'Air Conditioning', 'Kitchenette', 'Living Area', 'Balcony', 'Sofa Bed'],
                'is_available' => true,
            ],
            [
                'hotel_id' => $hotel->id,
                'room_number' => '301',
                'room_type' => 'Presidential Suite',
                'description' => 'Luxurious presidential suite with panoramic views, jacuzzi, and butler service.',
                'price_per_night' => 2500000.00,
                'capacity' => 2,
                'available_rooms' => 1,
                'images' => ['https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&h=600&fit=crop'],
                'amenities' => ['Free WiFi', 'Smart TV', 'Air Conditioning', 'Jacuzzi', 'Butler Service', 'Private Bar', 'Panoramic View', 'King Bed', 'Bathrobe & Slippers'],
                'is_available' => true,
            ],
            [
                'hotel_id' => $hotel->id,
                'room_number' => '103',
                'room_type' => 'Standard Room',
                'description' => 'Another comfortable standard room with garden view.',
                'price_per_night' => 550000.00,
                'capacity' => 2,
                'available_rooms' => 4,
                'images' => ['/assets/img/standard.jpg'],
                'amenities' => ['Free WiFi', 'TV', 'Air Conditioning', 'Private Bathroom', 'Garden View'],
                'is_available' => true,
            ],
            [
                'hotel_id' => $hotel->id,
                'room_number' => '202',
                'room_type' => 'Executive Suite',
                'description' => 'Elegant executive suite with work desk and premium amenities.',
                'price_per_night' => 1250000.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'images' => ['https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=600&fit=crop'],
                'amenities' => ['Free WiFi', 'Smart TV', 'Air Conditioning', 'Work Desk', 'Premium Toiletries', 'Express Check-in'],
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $roomData) {
            // Pastikan amenities dan images dikonversi ke JSON
            $roomData['amenities'] = json_encode($roomData['amenities']);
            $roomData['images'] = json_encode($roomData['images']);
            Room::create($roomData);
        }
    }
}