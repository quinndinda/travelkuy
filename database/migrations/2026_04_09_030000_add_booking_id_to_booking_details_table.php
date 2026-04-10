<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('booking_details', function (Blueprint $table) {
            // Tambahkan kolom flight_id jika belum ada
            if (!Schema::hasColumn('booking_details', 'flight_id')) {
                $table->foreignId('flight_id')->constrained()->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('booking_details', function (Blueprint $table) {
            $table->dropForeign(['flight_id']);
            $table->dropColumn('flight_id');
        });
    }
};