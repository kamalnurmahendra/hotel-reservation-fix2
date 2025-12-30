<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->string('payment_reference')->nullable()->after('payment_method');
            $table->timestamp('checked_in_at')->nullable()->after('payment_reference');
            $table->unsignedBigInteger('payment_processed_by')->nullable()->after('checked_in_at');

            // Add foreign key constraint
            $table->foreign('payment_processed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['payment_processed_by']);
            $table->dropColumn(['payment_method', 'payment_reference', 'checked_in_at', 'payment_processed_by']);
        });
    }
};