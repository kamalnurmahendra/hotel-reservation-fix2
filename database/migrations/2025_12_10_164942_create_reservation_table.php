<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id(); // ini sudah otomatis auto-increment

            $table->uuid('room_id');
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();

            $table->date('check_in');
            $table->date('check_out');
            $table->string('status');
            $table->decimal('total_price', 10, 2);

            $table->timestamps(); // 🔥 INI YANG HILANG
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
