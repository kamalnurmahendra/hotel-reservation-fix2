<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Check-out related fields
            $table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
            $table->decimal('final_amount', 10, 2)->nullable()->after('total_price');
            $table->decimal('late_checkout_fee', 10, 2)->default(0)->after('final_amount');
            $table->decimal('early_checkout_discount', 10, 2)->default(0)->after('late_checkout_fee');
            $table->decimal('additional_charges', 10, 2)->default(0)->after('early_checkout_discount');
            $table->decimal('service_charge', 10, 2)->default(0)->after('additional_charges');
            $table->decimal('tax_amount', 10, 2)->default(0)->after('service_charge');
            $table->json('checkout_details')->nullable()->after('tax_amount');
            $table->string('checkout_processed_by')->nullable()->after('checkout_details');

            // Index for better performance
            $table->index(['checked_out_at']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex(['checked_out_at']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'checked_out_at',
                'final_amount',
                'late_checkout_fee',
                'early_checkout_discount',
                'additional_charges',
                'service_charge',
                'tax_amount',
                'checkout_details',
                'checkout_processed_by'
            ]);
        });
    }
};