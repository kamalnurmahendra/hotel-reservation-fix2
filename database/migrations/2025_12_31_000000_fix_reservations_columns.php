<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Make customer_name nullable (use statement DB::statement because change() may need doctrine/dbal)
        if (Schema::hasTable('reservations')) {
            // Use raw SQL to avoid requiring doctrine/dbal for change()
            DB::statement("ALTER TABLE `reservations` MODIFY `customer_name` VARCHAR(255) NULL");

            Schema::table('reservations', function (Blueprint $table) {
                // Add columns that code expects if they do not exist
                if (!Schema::hasColumn('reservations', 'guest_name')) {
                    $table->string('guest_name')->nullable()->after('customer_name');
                }
                if (!Schema::hasColumn('reservations', 'guest_email')) {
                    $table->string('guest_email')->nullable()->after('guest_name');
                }
                if (!Schema::hasColumn('reservations', 'guest_phone')) {
                    $table->string('guest_phone')->nullable()->after('guest_email');
                }
                if (!Schema::hasColumn('reservations', 'number_of_guests')) {
                    $table->unsignedInteger('number_of_guests')->nullable()->after('guest_phone');
                }
                if (!Schema::hasColumn('reservations', 'special_requests')) {
                    $table->text('special_requests')->nullable()->after('number_of_guests');
                }
                if (!Schema::hasColumn('reservations', 'reservation_code')) {
                    $table->string('reservation_code')->nullable()->after('special_requests');
                }
                if (!Schema::hasColumn('reservations', 'payment_status')) {
                    $table->string('payment_status')->default('pending')->after('status');
                }
                // Ensure timestamps exist
                if (!Schema::hasColumn('reservations', 'created_at')) {
                    $table->timestamps();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('reservations')) {
            Schema::table('reservations', function (Blueprint $table) {
                if (Schema::hasColumn('reservations', 'guest_name')) {
                    $table->dropColumn('guest_name');
                }
                if (Schema::hasColumn('reservations', 'guest_email')) {
                    $table->dropColumn('guest_email');
                }
                if (Schema::hasColumn('reservations', 'guest_phone')) {
                    $table->dropColumn('guest_phone');
                }
                if (Schema::hasColumn('reservations', 'number_of_guests')) {
                    $table->dropColumn('number_of_guests');
                }
                if (Schema::hasColumn('reservations', 'special_requests')) {
                    $table->dropColumn('special_requests');
                }
                if (Schema::hasColumn('reservations', 'reservation_code')) {
                    $table->dropColumn('reservation_code');
                }
                if (Schema::hasColumn('reservations', 'payment_status')) {
                    $table->dropColumn('payment_status');
                }
            });

            // Revert customer_name to NOT NULL (set empty string as default to avoid errors)
            DB::statement("ALTER TABLE `reservations` MODIFY `customer_name` VARCHAR(255) NOT NULL DEFAULT ''");
        }
    }
};