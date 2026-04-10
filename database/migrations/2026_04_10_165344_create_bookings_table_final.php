<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus tabel jika ada
        Schema::dropIfExists('bookings');
        
        // Buat tabel baru
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('flight_id')->constrained('flights')->onDelete('cascade');
            $table->integer('qty')->default(1);
            $table->decimal('total_price', 12, 0)->default(0);
            $table->enum('status', ['pending', 'paid', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('payment_method', ['bca', 'cash'])->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamps();
            
            // Index untuk mempercepat query
            $table->index('booking_code');
            $table->index('user_id');
            $table->index('flight_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};