<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->unsignedBigInteger('package_id');
            $table->foreign('package_id')->references('id')->on('packages')->cascadeOnDelete();
            $table->string('item_type');
            $table->integer('unit_price');
            $table->integer('quantity');
            $table->integer('subtotal');
            $table->string('time_slot_label')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('booking_details');
    }
};