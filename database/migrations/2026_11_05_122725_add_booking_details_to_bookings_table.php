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
            // Add date range columns (start_date and end_date for all room types)
            $table->date('start_date')->nullable()->after('check_out_at');
            $table->date('end_date')->nullable()->after('start_date');
            
            // Add session/time slot info for meeting rooms and event halls
            $table->string('session_type')->nullable()->comment('Session: siang, malam, pagi for event_hall; half_day, full_day for meeting_room')->after('end_date');
            $table->integer('duration_hours')->nullable()->comment('Duration in hours for meeting_room bookings')->after('session_type');
            
            // Add table arrangement for event halls and meeting rooms
            $table->string('table_arrangement')->nullable()->comment('Table layout: classroom, banquet, theater, etc')->after('duration_hours');
            
            // Add booking metadata
            $table->integer('number_of_days')->nullable()->comment('Calculate number of days between start_date and end_date')->after('table_arrangement');
            $table->json('booking_details')->nullable()->comment('Store additional booking details as JSON')->after('number_of_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'start_date',
                'end_date',
                'session_type',
                'duration_hours',
                'table_arrangement',
                'number_of_days',
                'booking_details',
            ]);
        });
    }
};
