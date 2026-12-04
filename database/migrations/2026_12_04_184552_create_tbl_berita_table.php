<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_berita', function (Blueprint $table) {
            $table->increments('id');
            $table->string('judul_berita');
            $table->string('gambar')->nullable();
            $table->longText('isi_berita');
            $table->string('penulis');
            $table->date('tanggal_publikasi');
            $table->enum('status', ['Draft', 'Publikasi'])->default('Draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_berita');
    }
};