<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->string('order_id')->unique();
            $table->integer('amount');
            $table->string('payment_type');
            $table->enum('payment_status', ['Belum Bayar','Lunas','Gagal','Kedaluwarsa','Dikembalikan']);
            $table->string('snap_token')->nullable();
            $table->json('payment_details_json')->nullable();
            $table->datetime('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payments');
    }
};