<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('jadwal_uji', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->time('waktu');
        $table->enum('lokasi', ['TUK Sewaktu', 'TUK Mandiri']);
        $table->string('asesor');
        $table->timestamps();
    });
}
};