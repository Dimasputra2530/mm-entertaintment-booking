<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            $table->unsignedBigInteger('room_id');
            $table->foreign('room_id')->references('id')->on('rooms')->cascadeOnDelete();
            $table->enum('status', ['Menunggu Pembayaran','Dikonfirmasi','Selesai','Dibatalkan','Kedaluwarsa']);
            $table->integer('total_amount');
            $table->integer('down_payment')->nullable();
            $table->integer('remaining_amount')->nullable();
            $table->text('notes')->nullable();
            $table->datetime('expires_at');
            $table->datetime('check_in_at')->nullable();
            $table->datetime('check_out_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookings');
    }
};