<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update hotel price
        DB::table('hotels')->update(['price_per_night' => 800000]);

        // Update room prices
        DB::table('rooms')->where('room_type', 'Standard Room')->update(['price_per_night' => 500000]);
        DB::table('rooms')->where('room_type', 'Deluxe Room')->update(['price_per_night' => 750000]);
        DB::table('rooms')->where('room_type', 'Family Suite')->update(['price_per_night' => 1000000]);
        DB::table('rooms')->where('room_type', 'Presidential Suite')->update(['price_per_night' => 2500000]);
        DB::table('rooms')->where('room_type', 'Executive Suite')->update(['price_per_night' => 1250000]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to USD prices (assuming original were in USD)
        DB::table('hotels')->update(['price_per_night' => 200]);
        DB::table('rooms')->where('room_type', 'Standard Room')->update(['price_per_night' => 99.99]);
        DB::table('rooms')->where('room_type', 'Deluxe Room')->update(['price_per_night' => 149.99]);
        DB::table('rooms')->where('room_type', 'Family Suite')->update(['price_per_night' => 249.99]);
        DB::table('rooms')->where('room_type', 'Presidential Suite')->update(['price_per_night' => 599.99]);
        DB::table('rooms')->where('room_type', 'Executive Suite')->update(['price_per_night' => 299.99]);
    }
};
