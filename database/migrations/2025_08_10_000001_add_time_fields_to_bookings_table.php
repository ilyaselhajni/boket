<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dateTime('check_in_at')->nullable()->after('check_out');
            $table->dateTime('check_out_at')->nullable()->after('check_in_at');
            $table->integer('duration_minutes')->nullable()->after('nights');
        });

        // Backfill existing rows: set *_at using date at default times
        \DB::statement(
            "UPDATE bookings SET check_in_at = CONCAT(check_in, ' 15:00:00'), check_out_at = CONCAT(check_out, ' 11:00:00') WHERE check_in_at IS NULL OR check_out_at IS NULL"
        );

        // Derive duration in minutes when null
        \DB::statement(
            "UPDATE bookings SET duration_minutes = TIMESTAMPDIFF(MINUTE, check_in_at, check_out_at) WHERE duration_minutes IS NULL"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['check_in_at', 'check_out_at', 'duration_minutes']);
        });
    }
};

