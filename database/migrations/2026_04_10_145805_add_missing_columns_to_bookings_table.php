<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Cek dan tambah kolom flight_id jika belum ada
            if (!Schema::hasColumn('bookings', 'flight_id')) {
                $table->foreignId('flight_id')->constrained()->onDelete('cascade')->after('user_id');
            }
            
            // Cek dan tambah kolom qty jika belum ada
            if (!Schema::hasColumn('bookings', 'qty')) {
                $table->integer('qty')->default(1)->after('flight_id');
            }
            
            // Cek dan tambah kolom total_price jika belum ada
            if (!Schema::hasColumn('bookings', 'total_price')) {
                $table->decimal('total_price', 12, 0)->default(0)->after('qty');
            }
            
            // Cek dan tambah kolom payment_method jika belum ada
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->enum('payment_method', ['bca', 'cash'])->nullable()->after('payment_status');
            }
            
            // Cek dan tambah kolom customer_name jika belum ada
            if (!Schema::hasColumn('bookings', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('payment_method');
            }
            
            // Cek dan tambah kolom customer_email jika belum ada
            if (!Schema::hasColumn('bookings', 'customer_email')) {
                $table->string('customer_email')->nullable()->after('customer_name');
            }
            
            // Cek dan tambah kolom customer_phone jika belum ada
            if (!Schema::hasColumn('bookings', 'customer_phone')) {
                $table->string('customer_phone')->nullable()->after('customer_email');
            }
            
            // Cek dan tambah kolom payment_proof jika belum ada
            if (!Schema::hasColumn('bookings', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('payment_date');
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = ['flight_id', 'qty', 'total_price', 'payment_method', 'customer_name', 'customer_email', 'customer_phone', 'payment_proof'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};