<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_program_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program');
            $table->text('deskripsi')->nullable();
            $table->text('tujuan')->nullable();
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('status', ['Direncanakan', 'Berlangsung', 'Selesai'])->default('Direncanakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_program_kerja');
    }
};