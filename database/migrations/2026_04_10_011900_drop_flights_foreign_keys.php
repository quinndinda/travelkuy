<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['flight_id']);
        });
        Schema::table('booking_details', function (Blueprint $table) {
            $table->dropForeign(['flight_id']);
            $table->dropForeign(['booking_id']);
        });
    }
    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
        });
        Schema::table('booking_details', function (Blueprint $table) {
            $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }
};