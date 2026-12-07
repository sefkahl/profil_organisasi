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
    Schema::create('galeris', function (Blueprint $table) {
        $table->id();
        $table->string('judul_galeri', 100);
        $table->string('gambar');
        $table->text('keterangan')->nullable();
        $table->date('tanggal_kegiatan');
        $table->string('status')->default('Aktif');
        $table->timestamps();
    });
}
};
