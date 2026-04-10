<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->string('maskapai')->after('nama_pesawat')->nullable();
            $table->string('rute_asal')->after('maskapai')->nullable();
            $table->string('rute_tujuan')->after('rute_asal')->nullable();
            $table->date('tanggal_keberangkatan')->after('rute_tujuan')->nullable();
            $table->time('jam_keberangkatan')->after('tanggal_keberangkatan')->nullable();
        });
    }

    public function down()
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn(['maskapai', 'rute_asal', 'rute_tujuan', 'tanggal_keberangkatan', 'jam_keberangkatan']);
        });
    }
};