<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Cek apakah kolom flight_id sudah ada
            if (!Schema::hasColumn('bookings', 'flight_id')) {
                $table->unsignedBigInteger('flight_id')->after('user_id');
                $table->foreign('flight_id')->references('id')->on('flights')->onDelete('cascade');
            }
            
            // Cek kolom lain yang mungkin kurang
            if (!Schema::hasColumn('bookings', 'qty')) {
                $table->integer('qty')->default(1)->after('flight_id');
            }
            
            if (!Schema::hasColumn('bookings', 'total_price')) {
                $table->decimal('total_price', 12, 0)->default(0)->after('qty');
            }
            
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->enum('payment_method', ['bca', 'cash'])->nullable()->after('payment_status');
            }
            
            if (!Schema::hasColumn('bookings', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('payment_method');
            }
            
            if (!Schema::hasColumn('bookings', 'customer_email')) {
                $table->string('customer_email')->nullable()->after('customer_name');
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'flight_id')) {
                $table->dropForeign(['flight_id']);
                $table->dropColumn('flight_id');
            }
        });
    }
};