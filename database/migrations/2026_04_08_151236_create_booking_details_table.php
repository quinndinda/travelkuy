<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('booking_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('booking_id')->constrained()->onDelete('cascade');
    $table->foreignId('flight_id')->constrained()->onDelete('cascade');
    $table->integer('qty');
    $table->decimal('harga_saat_beli', 10, 2);
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('booking_details');
    }
};