<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   
public function up(): void
{
    Schema::create('tbl_agenda', function (Blueprint $table) {
        $table->id();
        $table->string('nama_agenda');
        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai')->nullable();
        $table->time('waktu_mulai')->nullable();
        $table->time('waktu_selesai')->nullable();
        $table->string('lokasi')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('warna', 20)->default('#3c8dbc');
        $table->enum('status', ['Akan Datang', 'Sedang Berlangsung', 'Selesai'])->default('Akan Datang');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_agenda');
    }
};
